# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003082 |
| **Nom et prénom** | ANDRIAMANANTENA Ryan |
| **Date** | 30/12/26 |
| **Durée réelle** | Environ 3h sans compter les breaks |
| **Dépôt public** | https://github.com/Earlgrayn/M1-Lab_Equipment_Checkout |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | `19:29 - Filling the rest of the journal` |
| **Système et version de Composer et PHP** | Windows, Composer 2.9, PHP 8.3 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

1. Le routage (`Router` et la table de routes en regex)
2. La lecture de la requête (`Request`: `parse_url`, `trim` sur `$_GET` et `$_POST`)
3. Le rendu des vues (`Controller::vue()` avec `extract`, `ob_start` et `ob_get_clean`)

La question notée pour le début de la séance 5 était: comment Composer génère-t-il le chargeur automatique à partir de `composer.json` et peut-on garder le préfixe `App\` pour nos propres classes ?

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:20 | 1 | Composer init + require `flightphp/core`; Add `vendor/` to `.gitignore`; Add the PSR-4 `autoload` in `composer.json` and replace `app/autoload.php` with `vendor/autoload.php`; Fill the journal | `composer require` fails: extension `openssl` non disponible | Activer `extension=openssl` dans `C:\php\php.ini` |
| 15:46 | 2 | Fill `public/index.php` and the 3 first Flight routes in `config/routes.php`; Add `afficher()`, `erreur()` and `chemin_courant()` in `helpers.php` (`afficher()` replaces `vue()`); Make `AccueilController` and `EquipementController` simple classes; Fill the journal | None | |
| 16:17 | 3 | Migrate `PretController` and the 3 `/prets` routes to Flight; Map `notFound` with `erreur(404)`; Delete `Router.php`, `Request.php` and `Controller.php`; Fill the journal | None | |
| 16:24 | 4 | Fill the comparison table (séance 4 VS Flight); Fill the journal | None | |
| 18:17 | 5 | Read `Route.php` and `Engine.php` in `vendor/flightphp/core`; Test `curl -i` on `GET /prets/3/retour`; Fill the journal | Comprendre ce que fait `Route.php:151-161` et où `Engine.php` décide du 405 et du 303 | Request an explanation of both (voir journal IA) |
| 18:50 | 6 | Challenge A: add `ApiController` and the 2 `/api/equipements` routes; Fill the journal | None | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse :
> - `composer.lock`: contient les versions exactes de chaque paquet installé (Flight et ses dépendances). On le versionne pour que `composer install` sur une autre machine donne exactement le même code que celui que j'ai testé, alors que `composer.json` ne donne que des intervalles de versions (`^3.19`)
> - `composer install` VS `composer update`: `install` installe les versions écrites dans `composer.lock` (ou le crée s'il n'existe pas) alors que `update` ignore le lock, cherche les versions les plus récentes permises par `composer.json` et réécrit `composer.lock`

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse :
> - qui crée le contrôleur: Flight. On lui donne seulement la classe PHP et la méthode à exécuter (`[EquipementController::class, 'detail']`) pour l'URL et la méthode HTTP de la route, et c'est lui qui crée l'objet puis appelle la méthode, alors qu'avec mon routeur de la séance 4 je faisais moi-même le `new $classe($requete)`
> - paramètre `int $id`: Flight passe les valeurs de l'URL sous forme de `string` et `Dispatcher.php` est en `declare(strict_types=1)`, donc PHP refuse la conversion automatique, même pour une adresse valide comme `/u/2`. Message exact: `Uncaught TypeError: App\Controllers\EssaiController::entier(): Argument #1 ($id) must be of type int, string given, called in .../vendor/flightphp/core/flight/core/Dispatcher.php on line 344`. Il faut donc déclarer `string $id` et convertir avec `(int) $id` dans le contrôleur

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `Request::methode()` et `chemin()` (`$_SERVER`, `parse_url`, `rtrim`) | `Flight::request()->method` et `->url`, avec `chemin_courant()` pour retirer les paramètres | 10 |
| Correspondance des routes | `Router::repartir()` : boucle sur la table, `preg_match`, comparaison de la méthode | `Flight::route('GET /equipements', [...])` | 25 |
| Paramètres d'URL | `array_shift`, `array_map('intval', ...)` et spread operator | `@id:[0-9]+` dans la route (la conversion en `int` reste dans le contrôleur) | 3 |
| Lecture de GET et POST | `Request::get()`, `post()` et `nettoyer()` | `Flight::request()->query` et `->data` (le `trim` reste dans le contrôleur) | 10 |
| Rendu des vues | `Controller::vue()` avec `extract`, `ob_start` et `ob_get_clean` | `Flight::render()` appelé par `afficher()` | 7 |
| Réponses 404 et 405 | fin de `Router::repartir()` : `erreur(405)` si le chemin existe, sinon `erreur(404)` | 405 géré par Flight, 404 par `Flight::map('notFound', ...)` | 5 |
| Redirection | `Controller::rediriger()` (`header('Location: ...')` et `exit`) | `Flight::redirect()` | 6 |
| Chargement des classes | `app/autoload.php` avec `spl_autoload_register` | `vendor/autoload.php` de Composer (PSR-4) | 12 |

> Réponse : Flight prend en charge le routage (correspondance des routes, extraction des paramètres, 405), la lecture de la requête, le rendu des vues et les redirections, et Composer le chargement des classes. Il reste à ma charge les modèles (`Equipement`, `Pret`, `Database`), la validation et les règles de gestion (comme les 14 jours), les gabarits et la mise en page, les messages flash, les helpers (`e()`, `url()`, `afficher()`, `erreur()`) et les tests

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :
> - différences avec mon routeur: Flight envoie le header `Allow` avec le 405 (le mien non), accepte le slash final tout seul grâce au `/?` ajouté à la fin du pattern (`Route.php` ligne 163) alors que mon `Request::chemin()` utilisait `rtrim`, et ne tient pas compte de la casse par défaut (`caseSensitive = false` dans `Router.php`) donc `/EQUIPEMENTS` donne 200 alors que mon routeur donnait 404. Sa page 405 est aussi du texte brut et pas ma mise en page
> - lecture du code source: la documentation dit qu'une route accepte une expression régulière mais seul le code montre ce qu'elle devient (`(?P<id>[0-9]+)`) et où sont décidés le 405, le header `Allow` et le code 303 par défaut

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 - le tableau de bord avec les 3 cartes | Oui |
| `GET /equipements/2` | 200 - la page de détail | Oui |
| `GET /equipements/abc` | 404 - la page d'erreur dans la mise en page (`notFound`) | Oui |
| `GET /equipements/999` | 404 - "Équipement introuvable." dans la mise en page | Oui |
| `POST /prets/nouveau` avec des données invalides | 200 - le formulaire réaffiché avec 5 erreurs | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers `/equipements/3` (302 à la séance 4) | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405 | Oui |
| `php tests/modeles.php` | 23 vérifications réussies sur 23 | Oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, dans `matchUrl()` (lignes 151 à 161). Un `preg_replace_callback` cherche `@nom` ou `@nom:pattern` (`#@([\w]+)(:([^/\(\)]*))?#`) et le remplace par un groupe nommé, donc `@id:[0-9]+` devient `(?P<id>[0-9]+)`. Sans pattern, il devient `(?P<id>[^/\?]+)`
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405 Method Not Allowed, avec le header `Allow: POST, OPTIONS`
  - Où: `Engine.php`, lignes 698 à 704. Après le dispatch, si aucune route n'a été exécutée, Flight regarde si une route correspondait à l'URL avec une autre méthode. Si oui, il appelle `methodNotFound()` (405), sinon `notFound()` (404)
  - Ce que fait `methodNotFound()` (ligne 912): elle ajoute le header `Allow` avec les méthodes permises puis envoie la réponse 405 avec `halt()`
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 (See Other) contre 302 à la séance 4
  - Où: `Engine.php`, ligne 928. La fonction `_redirect()` a `303` comme valeur par défaut de son paramètre `$code`
  - Séance 4: `header('Location: ...')` sans code donne 302 par défaut en PHP

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 15mn
- **Prompt envoyé** : "Mind explaining what's going on in Route.php:151-161?"
- **Réponse retenue (résumé)** : un `preg_replace_callback` remplace chaque `@nom:pattern` du pattern de la route par un groupe nommé `(?P<nom>pattern)`, donc `@id:[0-9]+` devient `(?P<id>[0-9]+)` (sans `:pattern`, il accepte n'importe quel texte sans `/`). Le `preg_match` qui suit retrouve ensuite chaque valeur par son nom et la passe au contrôleur
- **Réponse rejetée ou modifiée, avec la raison** : -
- **Vérification effectuée (documentation, test, relecture du code)** : relecture des lignes 151 à 161 de `Route.php` en suivant l'explication et comparaison avec le comportement observé (`/equipements/abc` donne 404 alors que `/equipements/2` marche)
- **Apprentissage (une phrase, avec vos mots)** : Flight remplace chaque `@id:[0-9]+` par un groupe nommé `(?P<id>[0-9]+)` et c'est le nom du groupe qui permet de retrouver la valeur et de la passer au contrôleur, alors que mon routeur de la séance 4 utilisait des groupes numérotés avec `array_shift`

### Échange n° 2

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 30mn (?)
- **Prompt envoyé** : "In `Engine.php`, where is the 405 decided when a route exists but with another HTTP method and where does `redirect()` get its default 303? Point me to the lines and explain briefly what each one does"
- **Réponse retenue (résumé)** : le 405 se décide en trois temps. `Router.php` (lignes 286 à 290) garde en mémoire une route dont l'URL correspond mais pas la méthode. Puis `Engine.php` (lignes 698 à 704) choisit `methodNotFound()` si cette route existe et `notFound()`. Enfin `_methodNotFound()` (lignes 912 à 921) ajoute le header `Allow` et envoie le 405 avec `halt()`. Le 303 vient de la valeur par défaut du paramètre `$code` de `_redirect()` (`Engine.php` ligne 928) qui envoie la réponse tout de suite, donc le code après `Flight::redirect()` s'exécute encore sans un `return`
- **Réponse rejetée ou modifiée, avec la raison** : -
- **Vérification effectuée (documentation, test, relecture du code)** : relecture des lignes citées dans `Router.php` et `Engine.php`
- **Apprentissage (une phrase, avec vos mots)** : Flight retient la route dont l'URL correspond mais pas la méthode et c'est ce qui lui permet de répondre 405 au lieu de 404

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : un `ApiController` avec deux méthodes qui réutilisent les modèles de la séance 4 sans les modifier
  - `liste()` renvoie `Equipement::tous()` avec `Flight::json()`
  - `detail()` renvoie `Equipement::trouver()` et, si l'identifiant est inconnu, un message JSON avec le code 404. Un `return` suit cet appel parce que `Flight::json()` écrit la réponse mais n'arrête pas le code
  - deux routes dans `config/routes.php`: `GET /api/equipements` et `GET /api/equipements/@id:[0-9]+`
- **Résultat** : résultats de `curl`
  - `GET /api/equipements`: 200, `Content-Type: application/json` et les 4 équipements dans un tableau
  - `GET /api/equipements/2`: 200 et `{"id":2,"reference":"PC-014","designation":"Ordinateur portable","etat":"Pr\u00eat\u00e9"}`
  - `GET /api/equipements/999`: 404, `Content-Type: application/json` et `{"erreur":"\u00c9quipement introuvable."}`
- **Limites constatées** :
  - `/api/equipements/abc` ne correspond à aucune route donc la réponse est la page 404 HTML du site et pas du JSON
  - les accents sont écrits `\u00e9` dans le JSON

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer installe les bibliothèques dont le projet dépend (comme Flight) avec leurs propres dépendances, en notant les versions dans `composer.json` et `composer.lock`. Il génère aussi `vendor/autoload.php`, un chargeur automatique qui charge les classes des bibliothèques et celles du projet donc plus besoin d'écrire soi-même les `require`

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> `composer.lock` contient les versions exactes installées donc quelqu'un qui fait `composer install` obtient le même code que celui testé. `vendor/` est lourd et se reconstruit entièrement à partir de `composer.json` et `composer.lock`

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Avec `Flight::route('HTTP_METHOD /pattern', [Classe::class, 'methode'])`, càd on donne à Flight la méthode HTTP, le pattern de l'URL et un tableau avec la classe du contrôleur et le nom de la méthode à exécuter. Quand une requête correspond à la fois à la méthode HTTP et au pattern, Flight crée l'objet de la classe et appelle la méthode avec les paramètres du pattern (`@nom`) sous forme de `string`

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> La redirection: `Flight::redirect()` envoie un 303 par défaut alors que mon `header('Location: ...')` de la séance 4 donnait un 302. Autre différence, Flight envoie le header `Allow` avec le 405

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> - les modèles (accès aux données avec PDO, `Equipement` et `Pret`)
> - la validation du formulaire et les règles de gestion (par exemple la durée maximale de 14 jours), ainsi que les gabarits HTML

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> - utiliser: il fournit un routeur, la lecture de la requête et les redirections déjà écrits et testés, donc moins de code à maintenir soi-même
> - s'en passer: on dépend d'une bibliothèque dont on doit suivre les versions et dont certains comportements (comme le 303 ou la gestion du 405) sont imposés

---

## 9. Bilan

- **Une notion maintenant claire** : la déclaration d'une route avec contrainte
- **Une notion encore floue** : les groupes nommés des regex (`(?P<id>[0-9]+)`) et comment leurs valeurs sont retrouvées après le `preg_match`
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `Route.php:151` de Flight (`preg_replace_callback` avec `use (&$ids)`) - je comprends que `$ids` garde les noms des paramètres trouvés mais pas vraiment comment le passage par référence dans la fonction fonctionne
- **Part du travail assistée par l'IA** (estimation en %) : 15%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. `docker --version` : Docker version 29.1.3, build f52814d
  2. `docker compose version` : Docker Compose version v2.40.3-desktop.1
  3.
- **Question à poser en début de séance 6** : -

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☒ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
