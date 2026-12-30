# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003082 |
| **Nom et prénom** | ANDRIAMANANTENA Ryan |
| **Date** | 30/12/26 |
| **Durée réelle** | Environ 2h20 |
| **Dépôt public** | https://github.com/Earlgrayn/M1-Lab_Equipment_Checkout |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | `f1adcb397adba6d0a97833962e8af6bd342d2d28` |
| **Système et version de Docker** | Windows, Docker 29.1.3 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☒ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☒ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

- `docker --version` : Docker version 29.1.3, build f52814d
- `docker run hello-world` : "Hello from Docker! This message shows that your installation appears to be working correctly."

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:20 | 1 | Run the first containers (`hello-world`, `php -v`, `php -m`, `docker images`, `docker ps -a`); Run `composer install` and `tests/modeles.php` inside containers; Fill the journal | None | |
| 22:54 | 2 | Create `docker/apache.conf` and `docker/entrypoint.sh`; Fill the blanks in `Dockerfile`; Create `.dockerignore`; `docker build -t pret-materiel .` then run it on port 8080; Fill the journal | Comprendre les instructions du `Dockerfile` (`sed -ri`, `--from`, `COPY . .`, `ENTRYPOINT` et `CMD`) | Request an explanation of each instruction |
| 00:11 | 3 | Write `docker-compose.yml`; Make `config/config.php` read `DB_FILE` with `getenv()`; Test `docker compose up --build`, a loan kept across `down` and `up`, then `down -v`; Fill the journal | None | |
| 00:25 | 4 | Run experiment A (with volume, `down -v`, without volume, volume restored); `docker volume inspect`; Fill the journal | None | |
| 00:43 | 5 | Run experiment B; `docker history pret-materiel` and `docker images`; Fill the journal | None | |
| 00:59 | 6 | Add a `healthcheck` to `docker-compose.yml`; Check the status with `docker compose ps`; Break `public/index.php` inside the container to get `unhealthy`; Fill the journal | How to add healthcheck to docker-compose | Consulted https://last9.io/blog/docker-compose-health-checks/ |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

Sorties et interprétation de chaque commande

| Commande | Sortie | Interprétation |
|---|---|---|
| `docker run --rm hello-world` | Image téléchargée puis "Hello from Docker!" | Docker télécharge l'image si elle n'existe pas en local, puis démarre le conteneur qui affiche son message et s'arrête |
| `docker run --rm php:8.3-cli php -v` | PHP 8.3.38 (cli) avec Zend OPcache | Le PHP vient de l'image et pas de ma machine, rien n'est installé chez moi |
| `docker run --rm php:8.3-cli php -m` | `PDO`, `pdo_sqlite`, `sqlite3`, `session`, `openssl`, `mbstring`, `json`... | Les extensions dont l'application a besoin sont déjà dans l'image |
| `docker images` | `hello-world` 25.9 kB, `php:8.3-cli` 750 MB | Une image téléchargée reste en local et sera réutilisée sans nouveau téléchargement |
| `docker ps -a` | Aucun conteneur de cette séance | `--rm` les a supprimés à leur arrêt |
| `docker run --rm -v "${PWD}:/app" -w /app composer:2 install` | "Nothing to install, update or remove" puis "Generating autoload files" | Composer tourne dans le conteneur mais travaille sur mon dossier, `vendor/` était déjà à jour par rapport à `composer.lock` |
| `docker run --rm -v "${PWD}:/app" -w /app php:8.3-cli php tests/modeles.php` | 23/23 vérifications réussies | Les tests passent dans le conteneur sans PHP ni Composer côté machine |

> Réponse : `--rm` supprime le conteneur automatiquement dès qu'il s'arrête. Sans cette option il reste dans `docker ps -a` à l'état arrêté. `-v` monte un dossier de la machine dans le conteneur (`"${PWD}:/app"` fait apparaître le dossier courant dans `/app`) donc les fichiers sont partagés et ce que le conteneur écrit est visible chez moi. L'option `-w` définit le dossier dans lequel la commande s'exécute. La version de PHP peut différer parce que le conteneur embarque son propre PHP avec ses extensions, séparé de celui de ma machine. L'hôte ne fournit que les fichiers et cela ne pose pas de problème tant que le code est compatible avec les deux versions

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

Fichiers fournis, ligne par ligne

`docker/apache.conf`

| Ligne | Rôle |
|---|---|
| `<Directory /var/www/html/public>` | Les règles qui suivent s'appliquent au dossier `public/` dans le conteneur |
| `AllowOverride None` | Apache ignore les fichiers `.htaccess`, seule cette configuration compte |
| `Require all granted` | Tout le monde peut lire ce dossier, sans cette ligne Apache répondrait 403 |
| `FallbackResource /index.php` | Toute URL qui ne correspond à aucun fichier réel est envoyée à `index.php`, c'est ce qui permet à Flight de recevoir `/equipements/3` (avec `php -S` le serveur intégré le faisait seul) |

`docker/entrypoint.sh`

| Ligne | Rôle |
|---|---|
| `#!/bin/sh` | Le script s'exécute avec le shell `sh` |
| `set -e` | Le script s'arrête dès qu'une commande échoue |
| `cd /var/www/html` | Se place dans le dossier du projet |
| `if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then` | Teste si le fichier de base n'existe pas, avec `DB_FILE` si la variable est définie et `data/pret.sqlite` sinon |
| `echo "Première exécution : création de la base"` | Écrit le message qui apparaît dans les logs au premier démarrage |
| `runuser -u www-data -- php init.php` | Crée la base en tant que `www-data`, l'utilisateur d'Apache, pour que PHP puisse ensuite écrire dans le fichier |
| `fi` | Fin du `if` |
| `exec "$@"` | Remplace le script par la commande reçue en argument (le `CMD`, ici `apache2-foreground`), Apache devient ainsi le processus principal du conteneur |

Instructions du `Dockerfile` (les trous à remplir sont `php`, `public`, `application`, `install` et `80`, et `ENTRYPOINT` pointe vers `entrypoint.sh`)

| Instruction | Rôle |
|---|---|
| `FROM php:8.3-apache` | Image de départ avec PHP 8.3 et Apache |
| `ENV APACHE_DOCUMENT_ROOT=...` | Variable d'environnement visible par les instructions suivantes et par Apache |
| `RUN sed -ri -e 's!...!...!g' ...` | Remplace `/var/www/html` par `${APACHE_DOCUMENT_ROOT}` dans les fichiers de `sites-available`, ce qui fait servir `public/` |
| `COPY docker/apache.conf ...` puis `RUN a2enconf application` | Copie la configuration puis l'active |
| `RUN apt-get update && apt-get install ...` | Installe `git` et `unzip` dont Composer a besoin, puis supprime le cache d'`apt` pour garder l'image légère |
| `COPY --from=composer:2 ...` | Récupère le programme `composer` depuis l'image `composer:2` |
| `WORKDIR /var/www/html` | Dossier courant dans l'image pour les instructions suivantes et pour le conteneur |
| `COPY composer.json composer.lock ./` puis `RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist` | Installe les dépendances en premier, sans les outils de développement, sans scripts, sans autoloader (`app/` n'est pas encore copié) et avec des archives plutôt que des clones git |
| `COPY . .` | Copie le projet (sans ce que `.dockerignore` exclut) dans le dossier de travail de l'image |
| `RUN composer dump-autoload --optimize && mkdir -p data && chown -R www-data:www-data data` | Génère l'autoloader avec une table des classes, puis crée `data/` et la donne à `www-data` pour que PHP puisse y écrire la base |
| `COPY docker/entrypoint.sh ...` puis `RUN chmod +x ...` | Copie le script et le rend exécutable |
| `EXPOSE 80` | Indique que le conteneur écoute sur le port 80, rien n'est publié tant qu'on n'utilise pas `-p` |
| `ENTRYPOINT ["entrypoint.sh"]` | Programme lancé en premier à chaque démarrage |
| `CMD ["apache2-foreground"]` | Argument par défaut de l'entrypoint, qui le lance avec `exec "$@"` |

> Réponse : On copie `composer.json` et `composer.lock` avant le reste du code parce que Docker met chaque couche en cache. La couche `composer install` n'est recalculée que si ces deux fichiers changent, donc modifier le code ne relance pas l'installation des dépendances qui est l'étape la plus lente. À la deuxième construction sans modification toutes les couches sont reprises du cache (12 étapes marquées `CACHED`) et la construction prend environ 3 secondes. Apache sert `public/` pour que seuls les fichiers prévus soient atteignables par une URL. `app/`, `config/`, `data/` (la base SQLite), `vendor/` et `composer.json` restent hors de portée du navigateur

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : 
> - La configuration vient de l'environnement pour que la même image puisse tourner partout (ma machine, un conteneur, un autre serveur) avec des valeurs différentes sans modifier le code ni reconstruire l'image. Les fichiers versionnés ne contiennent alors aucun chemin ni mot de passe propre à une machine
> - `docker compose down` arrête et supprime les conteneurs et le réseau mais garde les volumes, donc la base reste. `docker compose down -v` supprime aussi les volumes, donc la base disparaît et l'entrée la recrée au démarrage suivant (observé dans les logs)

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : Le volume est géré par Docker et `docker volume inspect seance-06_donnees` donne le point de montage `/var/lib/docker/volumes/seance-06_donnees/_data` avec le driver `local`. Sous Windows ce chemin est dans la machine virtuelle de Docker Desktop et pas dans un dossier de mon PC. Le seul élément de l'application qui mérite un volume est le dossier `data/` qui contient la base SQLite, car c'est la seule donnée qui change pendant l'utilisation. Le code, les dépendances et les vues reviennent de l'image à chaque démarrage.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : `COPY . .` copie tout le projet, donc n'importe quelle modification de code (une vue par exemple) change cette couche et invalide toutes celles qui viennent après. Si `COPY composer...` et `RUN composer install` étaient après, `composer install` serait relancé à chaque modification de code même quand les dépendances n'ont pas changé

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | `/` répond 200 et `/equipements/3` affiche "Disponible" | Oui |
| Logs du premier démarrage : création de la base | "Première exécution : création de la base" puis "Base créée : 4 équipements" | Oui |
| Logs d'un second démarrage : pas de recréation | Aucun message de création dans les logs après `down` puis `up` | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Prêt de `RP-003` créé (303 vers `/equipements/3`, état "Prêté"), toujours présent après `down` et `up` | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | Message de création affiché à nouveau, `RP-003` de nouveau "Disponible" | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | `/`, `/equipements` et `/equipements/1` répondent 200, `/equipements/999` répond 404 | Oui |
| `php tests/modeles.php` sur la machine hôte | 23/23 vérifications réussies | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :
  - Avec volume : le prêt créé est toujours présent après `docker compose down` puis `up -d` et les logs ne contiennent pas le message de création
  - Avec `down -v` : le volume est supprimé, l'entrée affiche "Première exécution : création de la base" puis "Base créée : 4 équipements" et la base est revenue à l'état initial (le prêt a disparu)
  - Sans volume : le prêt est présent tant que le conteneur existe, mais après `down` puis `up -d` il a disparu et le message de création s'affiche à nouveau
  - Volume rétabli ensuite, fichier Compose identique à l'original
- **Expérience B : durée de la 2e construction sans modification** : environ 1,4 s, toutes les instructions du `Dockerfile` sont reprises du cache (`CACHED`)
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
  - Vue modifiée (`app/Views/accueil.php`) : seules `COPY . .` et les instructions qui la suivent sont recalculées (`composer dump-autoload`, la copie de `entrypoint.sh` et son `chmod`), environ 3 s
  - `composer.json` modifié : tout est recalculé à partir de `COPY composer.json composer.lock ./`, donc `composer install` aussi, environ 10 s
  - Dans les deux cas les instructions qui précèdent (image de base, Apache, `apt-get`, Composer, `WORKDIR`) restent en cache
- **Expérience B : taille de l'image et couche la plus lourde** :
  - `docker images` indique 775 MB sur disque pour `pret-materiel` (196 MB de contenu compressé)
  - La couche la plus lourde fait 365 MB, c'est un `apt-get` de l'image de base `php:8.3-apache` qui n'est pas dans mon `Dockerfile`
  - Ma couche la plus lourde est `apt-get install git unzip` avec 38 MB, alors que `composer install` ajoute seulement 492 kB et `COPY . .` 168 kB

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :

  ```
  what is the job of apache.conf and entrypoint?
  In dockerfile:
  * I assume the ENV varName=varValueWhichIsAPath is like the usual env variable on windows
  * what is RUN sed... -ri? -e? and then that weird path/regex?
  * COPY I know how it works: pathToFileToCopy  destintationPath
  * what is a2enconf?
  * RUN is basically running commands on the container terminal
  * the next COPY is confusing tho...--from=smth:number path1 path2?
  * a workdir? Does it change anything? Where were we working before this line?
  * COPY, the normal one
  * RUN another command. but the additional parameters is a bit confusing tho, no-dev? no scripts, no autoloader, and prefer dist?
  * COPY, another weird one, two dots? Does this mean copy whatever is in the current directory of the PC to the current directory of the container? That sounds a bit odd, like isnt the container running on root or smth? Or was it changed from the workdir. Actually workdir is for the PC or the container?
  * normal copy and RUN
  * Expose port
  * Entrypoint? What for?
  * and what is this CMD?
  ```
- **Réponse retenue (résumé)** : `apache.conf` renvoie toute URL sans fichier correspondant vers `index.php` et `entrypoint.sh` crée la base au premier démarrage avant de lancer Apache avec `exec "$@"`. Dans le `Dockerfile` `sed -ri` modifie des fichiers sur place (`s!ancien!nouveau!g`), `a2enconf` active une configuration Apache, `--from=composer:2` copie un fichier depuis une autre image, `WORKDIR` fixe le dossier courant dans l'image et `COPY . .` copie le dossier du build (celui donné à `docker build`) vers ce dossier de travail. Les options de `composer install` (`--no-dev`, `--no-scripts`, `--no-autoloader`, `--prefer-dist`) évitent les outils de dev, les scripts, l'autoloader (pas encore de `app/`) et les clones git. `EXPOSE` ne fait que documenter le port, `ENTRYPOINT` est lancé en premier et reçoit le `CMD` comme arguments
- **Réponse rejetée ou modifiée, avec la raison** : Ma supposition que `RUN` s'exécute dans le terminal du conteneur était à corriger car `RUN` s'exécute pendant la construction de l'image dans un conteneur temporaire
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du `Dockerfile` en suivant l'explication
- **Apprentissage (une phrase, avec vos mots)** : `COPY . .` copie le dossier du build vers le dossier de travail de l'image et `ENTRYPOINT` lance toujours le script en premier avec le `CMD` comme argument

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, contrôle de santé
- **Démarche suivie** :
  - Ajout d'un `healthcheck` au service `web` dans `docker-compose.yml` avec `curl -f http://localhost/` toutes les 10 s, un délai maximum de 3 s, 3 essais et 10 s de démarrage laissées à Apache
  - `curl` est déjà dans l'image `php:8.3-apache` donc le `Dockerfile` n'a pas changé
  - Vérification avec `docker compose ps`, puis en renommant `public/index.php` dans le conteneur pour provoquer une panne
- **Résultat** :
  - Juste après `docker compose up -d` le statut est `Up 3 seconds (health: starting)`
  - Quelques secondes plus tard il passe à `Up 6 seconds (healthy)` et reste `healthy`
  - Après avoir renommé `public/index.php` dans le conteneur, le statut devient `Up About a minute (unhealthy)` et le dernier contrôle sort avec le code 22 de `curl` (erreur HTTP)
- **Limites constatées** :
  - Docker ne fait que marquer le conteneur `unhealthy`, il ne le redémarre pas
  - Le contrôle ne teste que `/` donc une erreur sur une autre page passe inaperçue

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> Une image est un modèle en lecture seule qui contient le système, les logiciels et le code de l'application en couches. Un conteneur est une instance en cours d'exécution d'une image et on peut en lancer plusieurs à partir de la même image

**2. Rôle d'un volume et exemple de donnée à y placer**

> Un volume est un espace de stockage géré par Docker qui survit à la suppression du conteneur. On y place les données qui changent pendant l'utilisation, comme le dossier `data/` avec la base SQLite

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Chaque instruction crée une couche mise en cache et dès qu'une couche change, toutes celles qui la suivent sont recalculées. On met donc d'abord ce qui change rarement (les dépendances) et ensuite ce qui change souvent (le code)

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Pour changer une valeur sans toucher au code ni reconstruire l'image, ce qui permet d'utiliser la même image sur plusieurs machines avec des valeurs différentes

**5. À quoi sert un fichier `.dockerignore` ?**

> Un fichier `.dockerignore` fonctionne comme un `.gitignore`, mais pour Docker. Là où `.gitignore` liste les fichiers que git ne doit pas versionner, `.dockerignore` liste ceux que Docker ne doit pas envoyer dans le build

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Avantage: l'application tourne dans le même environnement sur n'importe quelle machine avec une seule commande, sans installer PHP, Apache ni Composer. Limite: les images sont lourdes (775 MB pour cette petite application) et Docker doit être démarré

---

## 9. Bilan

- **Une notion maintenant claire** : l'ordre des instructions du `Dockerfile` et le cache
- **Une notion encore floue** : les variables d'environnement dans Docker, c'est-à-dire comment une valeur passe de `ENV` dans le `Dockerfile` ou de `environment` dans Compose jusqu'à `getenv()` dans PHP
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `Dockerfile:4`, le `sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' ...` dont je comprends l'effet mais pas comment l'écrire seul
- **Part du travail assistée par l'IA** (estimation en %) : 5%
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite est un fichier lu directement par PHP alors qu'un serveur est un programme séparé qui doit être démarré
  2. On ouvre le fichier par son chemin alors qu'on se connecte à un serveur par une adresse et un port avec un identifiant et un mot de passe
  3. SQLite ne permet qu'une écriture à la fois (le fichier entier est verrouillé) alors qu'un serveur gère plusieurs écritures et plusieurs clients en même temps
- **Question à poser en début de séance 7** : -

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☒ |
| Lire un `Dockerfile` | ☐ | ☐ | ☒ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☒ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☒ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [x] Tag `seance-06` créé et poussé
