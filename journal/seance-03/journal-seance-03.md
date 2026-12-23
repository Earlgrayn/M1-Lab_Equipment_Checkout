# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003082 |
| **Nom et prénom** | ANDRIAMANANTENA Ryan |
| **Date** | 23/12/26 |
| **Durée réelle** | Environ 3h40 |
| **Dépôt public** | https://github.com/Earlgrayn/M1-Lab_Equipment_Checkout |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | `12:38 - S3: Filling the rest of the journal` |
| **Système et version de PHP** | Windows, PHP 8.3 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
- Défaut 1: Les requêtes SQL concernant une table en particulier sont éparpillées dans les pages au lieu d'être regroupées au même endroit (chercher un équipement par id ou par référence, lister les équipements)
- Défaut 2: Les noms de pages sont écrits en dur à plusieurs endroits (`liste.php`, `detail.php?id=`, `formulaire.php?equipement=`)
- Défaut 3: La liste des états est répétée à plusieurs endroits (la contrainte CHECK du SQL et le tableau `ETATS`) donc ajouter un état demande de modifier chacun de ces endroits

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 8: 43 | 1 | Observe request behavior (URI/Chemin/Request); Fill the blanks in `helpers.php` chemin_courant(); PDO connection opens only once no matter how many times `connecter()` is called (`src/db.php`) | None | |
| 9:12 | 2 | Complete `routes.php`; Fill router.php; Update content of `index.php`: use `helper.php`'s repartir() and passes the routes from `routes.php`; Fill journal | Regex expression | Read through https://cs.lmu.edu/~ray/notes/regex/ pour une compréhension "basique" de comment écrire les regex; |
| 9:36 | 3 | Refactor: moving `css/styles.css` into `public`, moving logic blocks into its own file (`actions.php`), views + dataToDisplay are now built within `actions.php` methods; Added more helper func notamment `url()` et `vue()` (`classe_etat()` is just my seance-02 `whichColor()`); Added btn `Enregistrer le retour` | Comment le flow est glued together + how `ob_start()` work | Tracer le flow sur papier then request a simple explanation on how to prepare templates using `ob_start()` |
| 11:03 | 4 | Answer to the test questions  | None | |
| 11:10 | 5 | Conducting test on the public folder; Fill the journal | None | |
| 11:24 | 6 | Confirmation message using php session; Added alert-success color override in `styles.css`; Fill the journal | None | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :
> - `/equipements` VS `/equipements/`: avant `rtrim`, `chemin_courant()` renvoie `/equipements/` avec le slash final donc ce sont deux chaînes différentes pour la même page et une route définie pour `/equipements` ne correspondrait pas à `/equipements/`. Après `rtrim`, le slash final est retiré donc les deux adresses donnent le même chemin `/equipements`
> - `public/` en racine: le serveur ne peut servir que ce qui se trouve dans son dossier racine. Avec `public/` seul `index.php` est accessible depuis le browser alors qu'avec `seance-03/` comme racine, `src/`, `templates/` et `data/pret.sqlite` pourraient être demandés directement par leur adresse

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
> - `...` dans `$action(...)`: appelé spread operator, il transforme les éléments d'un tableau en arguments séparés. Par exemple `$action(...[3])` équivaut à `$action(3)` (3 étant le seul élement du tableau), ce qui permet au routeur d'appeler n'importe quelle action avec le bon nombre de paramètres
> - 404 VS 405: 404 veut dire que l'adresse n'existe pas du tout. 405 veut dire que l'adresse existe mais la méthode utilisée est incorrecte (par exemple un POST sur `/equipements`). Les distinguer permet de savoir si c'est l'adresse ou la méthode qu'il faut corriger
> - conversion en entiers: les valeurs capturées par regex sont des `string`. Les convertir avec `intval` donne à l'action un vrai `int` (comme son paramètre `int $id`) et évite de manipuler du texte venant de l'URL dans le reste du code

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :
> - Un seul fichier PHP est accessible directement depuis le browser: `public/index.php` (le dossier `public/` ne contient que ce fichier et le CSS)
> - Chaque ancienne page contenait le `require` des fichiers de `inc/` suivi de `connecter()`, la définition de `$titre` et `$pageActive` avant d'inclure `header.php` et `footer.php` et des redirections ((`http_response_code(404)` et `header('Location: ...')`)). All that now written once dans `public/index.php` (load files avec `require`), `layout.php` (header, nav avec le lien actif déterminé par le chemin courant et footer), `erreur()` et `rediriger()`

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers de configuration, passwords et les bases de données doivent rester en dehors de `public/` car tout ce qui se trouve dans la racine du serveur peut être demandé directement par son adresse. Seuls le point d'entrée and static files (CSS, images) can be placed in `public/`

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200: le dashboard avec le count par état s'affiche | Oui |
| `GET /equipements/` | 200: la liste s'affiche car le slash final est retiré par `rtrim` donc c'est la même route que `/equipements` | Oui |
| `GET /equipements/3?q=x` | 200: la fiche de l'équipement 3 s'affiche et `?q=x` est ignoré car le routeur ne compare que le chemin | Oui |
| `GET /equipements/999` | 404: "Équipement introuvable." | Oui |
| `GET /equipements/abc` | 404: "Page introuvable." car `abc` ne correspond pas à `(\d+)` | Oui |
| `POST /equipements` | 405: "Méthode non autorisée pour cette adresse." | Oui |
| `GET /prets/3/retour` | 405: "Méthode non autorisée pour cette adresse." | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 409: "Ce prêt a déjà été rendu." et rien n'est modifié une seconde fois | Oui |
| `GET /index.php` | 404: le fichier est bien exécuté par le serveur mais `/index.php` n'est dans aucune route | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `/pret.sqlite` => 200 et le browser télécharge le fichier
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois (et aussi 404 pour `/pret.sqlite`). Le serveur ne trouve aucun fichier correspondant dans `public/` donc il exécute `index.php` et le routeur ne trouve aucune route
- **Explication du risque** : tout ce qui se trouve dans le dossier racine du serveur peut être téléchargé par n'importe qui connaissant l'adresse. Avec la base dans `public/`, tous les emprunteurs et leurs e-mails sont lisibles et ce serait pareil pour un fichier de config contenant un mot de passe
- **Règle d'architecture retenue** : ne mettre dans `public/` que `index.php` et les static files (CSS, images). La config, les mots de passe, les BDD et le code source restent en dehors

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 15min de recherche sur google
- **Prompt envoyé** : "What exactly does `ob_start` do and how does it work? What about `ob_get_clean`?"
- **Réponse retenue (résumé)** : `ob_start()` démarre un output buffering: anything PHP prints afterwards (le HTML d'un template, un `echo`) goes into that buffer au lieu d'être envoyé au browser. Avec `ob_get_clean()` on récupère le contenu du buffer
- **Réponse rejetée ou modifiée, avec la raison** : -
- **Vérification effectuée (documentation, test, relecture du code)** : building vue() then test si le contenu rendered within layout.php
- **Apprentissage (une phrase, avec vos mots)** : Dans `vue()`, on appelle `ob_start()` puis `require` du template et `ob_get_clean()` récupère ce contenu dans `$contenu` qui sera displayed à l'intérieur de `<main>` de `layout.php`

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Démarrer la session avec `session_start()` dans `public/index.php`. Dans `helpers.php`, `message_flash()` garde un message dans `$_SESSION['flash']` et `lire_flash()` le lit puis le supprime avec `unset` pour qu'il ne s'affiche qu'une seule fois. `message_flash()` est appelée juste avant `rediriger()` dans `action_enregistrer()` et `action_retour()`. `vue()` récupère le message et le passe à `layout.php` qui l'affiche dans une alerte `alert-success` (dont la couleur est surchargée dans `style.css` avec le vert de l'ITU)
- **Résultat** : `journal/seance-03/captures/success-return.png` et `journal/seance-03/captures/success-loan.png`
- **Limites constatées** : -

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Toutes les requests passent par ce point (`index.php`), évitant ainsi d'exposer les autres fichiers (BDD, passwords, pages) et les protège d'un accès ou manipulation directe. Ce qu'il résout: avant, toutes les pages étaient directement accessibles en tapant leur adresse

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> `php -S localhost:8000 -t public` avec `-t` qui dit que public est le dossier racine

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> IL contient à la fois le chemin/path + les paramètres additionel (`?smth=value`). On isole le chemin grâce à `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)`

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 quand la ressource est introuvable. 405 quand la resource existe mais la méthode HTTP utilisée pour y accéder est incorrecte (utiliser une méthode POST sur une resource uniquement accessible via GET, etc)

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> le premier marque le début du tampon/output buffering en mémoire. Le second récupère le contenu de ce tampon puis free/clean le tampon

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> - toutes les fonctions sont réunies dans un seul fichier, mixant à la fois les méthodes pour Equipement et pour Prêt (chaque entité pourrait avoir leur propre fichier de "service")
> - ceci mis à part, la logique est mélangé avec des accès directs à la base (requêtes SQL)

---

## 9. Bilan

- **Une notion maintenant claire** : `ob_start` et `ob_get_clean`
- **Une notion encore floue** : regex, dûr à faire de mémoire sans référence
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `router.php:7` (`preg_match`) - I get that it does some sort of matching/comparison using the regex pattern (`$motif`) et le `$chemin` mais comment exactement internally is something I cannot explain
- **Part du travail assistée par l'IA** (estimation en %) : 5%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les actions sont des fonctions globales rangées dans un seul fichier (`actions.php`) qui mélange Equipement et Prêt
  2. Le SQL est écrit directement dans les actions au milieu de la logique ce qui rend les requêtes difficiles à retrouver et à réutiliser
  3. La disponibilité d'un équipement est vérifiée dans `validate()` avant la transaction et l'`UPDATE` ne la refait pas donc deux envois presque simultanés pour le même équipement pourraient passer la validation et créer deux prêts
- **Question à poser en début de séance 4** : -

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
