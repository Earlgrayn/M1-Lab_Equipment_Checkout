# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003082 |
| **Nom et prénom** | ANDRIAMANANTENA Ryan |
| **Date** | 30/12/26 |
| **Durée réelle** | Environ 2h40 |
| **Dépôt public** | https://github.com/Earlgrayn/M1-Lab_Equipment_Checkout |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | `13:19 - Fill the rest of the journal` |
| **Système et version de PHP** | Windows, PHP 8.3 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☒ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10:02 | 1 | Create the folder structure from the TP; Fill `Database.php` and `Equipement.php` (+ my own `idParReference()`, previously `getEquipementIdFromRef`); Fill the journal | None | |
| 10:29 | 2 | Fill `autoload.php` and `public/index.php`; Move `config.php` into `config/`; Update `init.php` to use `Database::connexion()`; Test the autoloader with a temporary `essai.php` (deleted after); Fill the journal | `use` VS `require` : comment PHP retrouve le fichier d'une classe | Request a simple explanation on how `spl_autoload_register` and `namespace` work together |
| 11:10 | 3 | Fill `Request`, `Controller`, `Router`, the three controllers and `Pret`; Fill `config/routes.php` and `app/helpers.php`; Move the views to `app/Views/` (`$chemin` now given by `vue()` instead of `chemin_courant()` in `layout.php`); Delete `src/` and `templates/`; Test every route from séance 3; Fill the journal | None | |
| 12:19 | 4 | Fill `tests/modeles.php` with a temporary db inside `tests/tmp/`; Make `DB_FILE` overridable in `config.php`; Fill the journal | Supprimer la base temporaire à la fin (SQLite garde le fichier ouvert sous Windows) | Remettre `Database::$pdo` à `null` avec `ReflectionProperty` avant le `unlink` |
| 12:35 | 5 | Add the 14 days rule in `Pret::valider()` (+ 2 tests in `tests/modeles.php`); Run the three `grep` audits; Fill the journal | None | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse :
> - `static`: la méthode appartient à la classe et non à un objet donc on peut l'appeler directement comme `Equipement::trouver(3)` sans faire de `new`. Une méthode `static` n'a pas de `$this` puisqu'il n'y a aucun objet derrière
> - connexion dans une propriété statique: la propriété `static` est partagée par toute la classe et existe une seule fois par requête donc `Database::connexion()` ouvre le PDO au premier appel (`self::$pdo === null`) et renvoie le même ensuite. Chaque modèle peut s'en servir sans ouvrir une nouvelle connexion ni se passer un objet
> - `self::` VS `$this->`: `self::` désigne la classe elle-même alors que `$this->` désigne l'objet actuel et ne marche que dans une méthode d'instance

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse :
> - appel de la fonction du chargeur: PHP l'appelle quand une classe est utilisée sans avoir encore été chargée (`new Router()`, `Equipement::tous()`). Le `use` en haut du fichier ne charge rien, il permet seulement d'écrire un nom court au lieu d'un nom complet (Router VS App\Core\Router)
> - nom de fichier différent du nom de la classe: le chargeur construit le chemin à partir du nom complet de la classe donc si le fichier ne porte pas le même nom, `is_file` échoue, rien n'est chargé et PHP s'arrête avec l'erreur `Class not found`

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse :
> - `erreur()` publique: le routeur doit pouvoir l'appeler lui-même pour les erreurs 404 et 405, qui n'appartiennent à aucun contrôleur. Il crée donc un `Controller` de base et appelle `erreur()` dessus, ce qui n'est possible que si la méthode est publique (une méthode `protected` ne s'appelle que depuis la classe ou ses enfants)
> - validation dans le modèle: les règles de gestion sont écrites une seule fois à côté des données qu'elles protègent, donc le contrôleur reste court (il appelle `Pret::valider()` et affiche les erreurs) et la même validation peut être appelée depuis un autre contrôleur ou depuis `tests/modeles.php` sans navigateur

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse :
> Tout ce qui dépend d'une vraie requête HTTP: le routeur (`Router`), les contrôleurs (redirections, codes 404/405/409, sessions et messages flash) et les vues (le HTML affiché, `layout.php`). Le script appelle seulement les méthodes des modèles qui ne demandent que la base de données, alors que ces parties lisent `$_SERVER`, `$_GET`, `$_POST` et `$_SESSION` et envoient des en-têtes, donc elles ne s'exécutent que pendant une requête (navigateur ou `curl`)

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse :
> - fichiers modifiés: un seul fichier de l'application, `app/Models/Pret.php` (la règle dans `valider()`). J'ai aussi modifié `tests/modeles.php` pour ajouter deux vérifications
> - comparaison avec la séance 2: l'effort en nombre de fichiers est le même (un seul, `formulaire.php`), mais là-bas il fallait retrouver `validate()` au milieu du HTML et du traitement du POST et on ne pouvait pas la tester sans navigateur. Ici la règle est dans le modèle, qui ne contient que des données et des règles de gestion

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 21 écrites et 21 réussies (code de sortie 0) | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune ligne affichée | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucune ligne affichée | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucune ligne affichée | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | Mêmes codes qu'à la séance 3 (200, 404, 405, 302, plus 409 sur un second retour) | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : dans `Pret::valider()`, un prêt de plus de 14 jours (`DUREE_MAX_JOURS`) donne l'erreur "Un prêt ne peut pas dépasser 14 jours.". Un seul fichier de l'application modifié, `app/Models/Pret.php`, plus `tests/modeles.php` pour ajouter 2 vérifications
- **Même modification dans la séance 2 : fichiers concernés** : un seul aussi, `formulaire.php`, puisque `validate()` y était écrite, au milieu du HTML et de la gestion du POST
- **Conclusion sur la séparation des responsabilités** : le nombre de fichiers est le même mais la règle se trouve maintenant à un seul endroit prévu pour elle (le modèle) et rien d'autre n'a eu besoin de changer. Elle se teste aussi sans navigateur avec `tests/modeles.php`, ce qui n'était pas possible avec `formulaire.php` puisque la validation y était mélangée avec le HTML

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : -
- **Prompt envoyé** : "does this mean that spl thing just adds a require behind the scenes when smth was forgotten to be imported...isn't that kind of ugly, like, hiding plain sight the dependencies used? What could be the use case of this?"
- **Réponse retenue (résumé)** : `use` ne charge rien, il donne seulement un nom court à une classe. L'autoloader remplace les `require`, pas les `use`, donc la liste des dépendances reste visible en haut du fichier. Il évite de maintenir une liste de `require`, ne charge que les classes réellement utilisées
- **Réponse rejetée ou modifiée, avec la raison** : -
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `autoload.php` et test avec un `essai.php` temporaire qui appelle `Equipement::tous()` sans aucun `require` de la classe
- **Apprentissage (une phrase, avec vos mots)** : `use` behaves like an `import` mais qui ne charge rien, le fichier est `require` par l'autoloader seulement au moment où la classe est utilisée

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : -
- **Prompt envoyé** : "How does the abreviation even work...or the naming actually. The arborescence has small case app/Core but `use` uses App/Core with uppercase. I assume the last part of the `use` is the filename without the `.php` extension"
- **Réponse retenue (résumé)** : le nom complet d'une classe vient de la ligne `namespace` écrite dans son fichier (comme `namespace App\Models;`). L'autoloader retire le préfixe `App\`, remplace `\` par `/` et ajoute `.php` à partir de `app/`
- **Réponse rejetée ou modifiée, avec la raison** : la première explication passait par le fonctionnement de l'autoloader alors qu'il suffisait de dire que le nom vient du `namespace` écrit dans le fichier, comme en C# ou en React + TS où le dossier n'est pas non plus le namespace (contrairement à Java et ses Packages)
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `autoload.php` et des lignes `namespace` de `Database.php` et `Equipement.php`
- **Apprentissage (une phrase, avec vos mots)** : Le nom complet d'une classe vient du `namespace` écrit dans son fichier

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> - Modèle: lit et écrit les données et applique les règles de gestion
> - Vue: affiche des données déjà prêtes, sans aucun accès à la base
> - Contrôleur: reçoit la requête, appelle le modèle puis choisit la vue (ou la redirection) et lui transmet les données

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> - Un modèle ne contient ni HTML, ni `$_GET`/`$_POST`, ni redirection
> - Un contrôleur ou une vue ne contient aucune requête SQL et n'appelle pas `Database`, tout passe par un modèle

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur (enregistré avec `spl_autoload_register`) est appelé par Php quand une classe est utilisée sans avoir été chargée et évite d'écrire un `require` par classe. Il retire le préfixe `App\` du nom complet, remplace `\` par `/` et ajoute `.php` à partir du dossier `app/` donc `App\Models\Pret` donne `app/Models/Pret.php`

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Parce que le modèle ne dépend que de la base, on peut l'appeler directement avec une base temporaire et vérifier ses règles rapidement et de façon répétable (`php tests/modeles.php`), sans cliquer dans des formulaires ni toucher aux vraies données

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> - `static`: appartient à la classe, s'appelle sans créer d'objet et n'a pas de `$this`. Exemple `Equipement::tous()` ou `Database::connexion()`
> - instance: s'appelle sur un objet créé avec `new` et peut utiliser `$this`. Exemple les méthodes des contrôleurs comme `EquipementController::liste()`, que le routeur appelle sur `new $classe($requete)` et qui lit `$this->requete`

**6. Deux limites de ce MVC fait maison**

> - Beaucoup de code à maintenir soi-même: le routeur, le chargeur, `Request` et la validation sont écrits à la main alors qu'une bibliothèque les fournit déjà et les teste pour nous
> - Des fonctionnalités absentes: pas de moteur de gabarits (les vues restent du PHP mélangé au HTML et il faut penser à échapper avec `e()` à la main) et des routes écrites en regex sans nom donc les adresses sont répétées en dur dans les contrôleurs et les vues

---

## 9. Bilan

- **Une notion maintenant claire** : les namespaces et le chargeur auto (le `namespace` donne le nom complet de la classe et le chargeur retrouve le fichier à partir de ce nom)
- **Une notion encore floue** : les tests (combien de vérifications écrire et quoi tester à part le comportement attendu (cas limites, erreurs...))
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `tests/modeles.php:78` (`new ReflectionProperty(Database::class, 'pdo')`) - je comprends qu'elle sert à atteindre la propriété privée `$pdo` pour fermer la connexion mais pas comment `Reflection` fonctionne
- **Part du travail assistée par l'IA** (estimation en %) : 10%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routage (`Router` et la table de routes en regex)
  2. La lecture de la requête (`Request`: `parse_url`, `trim` sur `$_GET` et `$_POST`)
  3. Le rendu des vues (`Controller::vue()` avec `extract`, `ob_start` et `ob_get_clean`)
- **Question à poser en début de séance 5** : comment Composer génère-t-il le chargeur automatique à partir de `composer.json` et peut-on garder le préfixe `App\` pour nos propres classes ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
