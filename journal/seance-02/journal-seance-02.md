# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003082 |
| **Nom et prénom** | ANDRIAMANANTENA Ryan |
| **Date** | 22/12/26 |
| **Durée réelle** | Environ 4h40 en continu |
| **Dépôt public** | https://github.com/Earlgrayn/M1-Lab_Equipment_Checkout |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | `17:07 - "Filling the rest of the journal"` |
| **Système et version de PHP** | Windows, PHP 8.3 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 8:29 | 1 | Pasted the provided code in the TP-seance-02.md  | None | |
| 8:32 | 1 | Filling blanks in `schema.sql`, `db.php`, `init.php` | `db.php` connecter(); `init.php` blanks | Looked at https://www.php.net/manual/en/ref.pdo-sqlite.connection.php + un ancien fichier d'un TP en S3 avec Flight pour trouver quoi mettre dans les `setAttribute`; guessing what goes in the blanks à partir de la description des method/function proposés par l'extension php de l'IDE |
| 9:30 | 1 | Premier `php init.php` (`Base créée : 4 équipements`);  ajouter `pret.sqlite` dans .`gitignore`; second `php init.php` | None | |
| 9:43 | 1 | Answer the Part 1 question | Role of ERRMODE_EXCEPTION | Recherche google |
| 10:02 | 2 | Copy liste.html > liste.php; Fill the blanks | None | |
| 10:16 | 2 | Status colored pills are back | None | |
| 10:32 | 2 | Message when no equipment | None | |
| 10:40 | 2 | Answer to Part 2 question | None | |
| 10:56 | 3 | Edit `<a>` to use `.php`; Loan form's `select/option` use data from DB, prefiltered by the query | None | |
| 11:12 | 3 | Preselect equipment if provided in the URL | how to preselect | Using the attribute `selected` https://www.w3schools.com/tags/tag_option.asp |
| 11:39 | 3 | Form field validations; Error alert | How to check for a valid email format | PHP - Validate E-mail (https://www.w3schools.com/php/php_form_url_email.asp) |
| 12:06 | 3 | Preserve field values on error | Preserving the value of the selected equipment | La logique de présélection doit mtn handle two cases: on a first visit (GET) the option is selected by comparing the equipment id with the one in the URL (`(int) $eq['id'] === $id`). After a form submission (POST), the option is selected by comparing its reference avec la valeur envoyée (`$eq['reference'] === $valeurs['equipement']`)|
| 12:34 | 3 | Save loan; Update status; Redirect to `liste.php` | How to do transactions with PDO | Use of `beginTransaction()` + `commit()` (+ `rollBack()` in catch case) https://www.php.net/manual/en/pdo.begintransaction.php |
| 12:58 | 3 | Réponse aux tests de Part 3 + question | None | |
| 13:13 | 4 | Get ID from `detail.php?id=...`; display ref, label, state, loan history | None | |
| 13:34 | 4 | "Emprunter" button appear only when status is "Disponible" + change redirection in `formulaire.php` | None | |
| 13:45 | 5 | Counting dupe lines | None | |
| 13:57 | 5 | Creating reusable code  blocks in `inc/` to be imported: `header.php`, `footer.php`, `functions.php` + Refactor | None | |
| 14:24 | 5 | Answering Part 5 question | None | |
| 14:39 | 6 | Testing the SQL injection; Filling the test questions| None | |
| 14:51 | 6 | Fixing the concat issue in searchQuery | None | |
| 15:20 | 6 | Testing XSS breach | None | |
| 15:37 | 6 | Réponse à la auestion de Part 6 | None | |
| 15:46 | 7 | `index.php`: display how many equipments per status | None | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :
> - `init.php`: aucune différence, ceci parceque dans init on execute `schema.sql` pour créer le .sqlite et dans `schema.sql`, les premières lignes `drop` les tables qui existaient déjà donc no error
> - `ERRORMODE:EXCEPTION`: lorsque renvoit une erreur, cette ligne fait que PDO puisse `throw` l'erreur. Sans elle PDO fails silently
> - `fichier sqlite`: elle ne doit pas être versionné car c'est la database...

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :
> - `<?= ... ?> ` est juste une abréviation de `<?php echo ... ?>`, ces deux syntaxes font la même chose
> - `(int)`: on effectue une conversion (type casting) pour garantir que seul un entier est affiché dans l'URL, une mesure de protection contre l'injection XSS. Si la valeur restait un `string`, elle pourrait contenir du code (par exemple `"><script>...`) et être interprétée par le navigateur

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : La page affichée est liste.php donc F5 la recharge simplement. Sans redirection, F5 renverrait le POST mais la vérification de disponibilité afficherait "Cet équipement n'est pas disponible"

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 
> - 27 de `<!DOCTYPE html>` à `</header>`, 7 en `<footer>` à `</html>` donc environ 34 par page: 34*3 = 102 lignes total. Avec ma fonction `whichColor()` on rajoute 12*2 d'où 126 lignes.
> - `include VS require`: les deux permettent d'insérer le code d'un autre fichier sans avoir à le réécrire dans chaque page. La différence vient de ce qui se passe quand le fichier est missing/not found. `include` affiche un warning et le reste du script php fonctionne. `require` provoque un fatal error et arrête le script
> - le header dépend de variables qu'il ne définit pas (`$titre` et `$pageActive`, définies dans chaque page). Si l'une est mal orthographiée ou absente, soit PHP affiche un avertissement « undefined variable », soit (avec ??) une valeur par défaut est utilisée en silence, ce qui cache l'erreur. Ces variables doivent aussi être définies avant l'inclusion. Enfin, tout partage le même scope, càd un fichier inclus peut écraser sans prévenir une variable de la page qui l'inclut.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :
> - Une requête préparée suffit à protéger contre l'injection SQL puisque la valeur saisie est envoyée séparément et n'est jamais interprétée comme du code SQL. Par contre elle ne protège pas l'affichage. Une valeur comme `<script>` est stockée telle quelle dans la base, et c'est l'échappement HTML qui l'empêche d'être exécutée par le browser au moment de l'afficher
> - Les deux protections ne sont donc pas interchangeables. Elles protègent des interpréteurs différents: le moteur SQL pour l'une et le browser pour l'autre

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Le browser bloque l'envoi (certains fields ont `required`) donc aucune requête| Oui |
| E-mail invalide | Message "L'adresse e-mail n'est pas valide" et les champs saisis sont conservés | Oui |
| Retour antérieur à la sortie | Message "Le retour prévu ne peut pas être antérieur à la date de sortie" | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers `liste.php`, le prêt est inséré et l'équipement passe à "Prêté" | Oui |
| Actualisation (F5) après enregistrement | La page affichée est `liste.php` donc F5 la recharge simplement. Sans redirection, F5 renverrait le POST mais la vérification de disponibilité afficherait "Cet équipement n'est pas disponible" | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message "Cet équipement n'est pas disponible". Une référence inexistante donne le même résultat | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
  ```php
  $searchQuery = "
    SELECT * 
    FROM equipements 
    WHERE designation 
    LIKE '%" . $q . "%' 
    ORDER BY reference
  ";
  $equipements = $pdo->query($searchQuery)->fetchAll();
  echo("===> Search: " . $searchQuery);
  ```
- **Recherche normale** (valeur saisie et résultat) : `ca` => `SELECT * FROM equipements WHERE designation LIKE '%ca%' ORDER BY reference` => Caméra
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  ```sql
  SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference 
  ```
  Tous les équipements s'affichent; Ceci parce que l'input `' OR '1'='1` ferme prématurément le query avec ' puis rajoute une seconde condition `OR '1'='1%'`. La première condition `LIKE '%'` match toutes les lignes de la table en base
- **Correction appliquée** (copiez la ligne de code) :
  ```php
  $searchQuery = "
    SELECT * 
    FROM equipements 
    WHERE designation 
    LIKE ? 
    ORDER BY reference
  ";
  $stmt = $pdo->prepare($searchQuery);
  $stmt->execute(['%' . $q . '%']);
  $equipements = $stmt->fetchAll();
  ```
  Ceci fonctionne car la requête préparée envoie la valeur séparément du code SQL. `' OR '1'='1` est donc cherché comme simple texte dans les désignations (non interprété comme du SQL)
- **Résultat après correction** : `' OR '1'='1` => `SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference` => Aucun équipement

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?> ·`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : Un message d'alerte pop-up à chaque fois qu'on essaie d'entrer dans la page de l'équipement emprunté. La valeur enregistrée n'apparait pas dans l'historique
- **Explication** : la valeur est stockée comme telle mais comme elle est affichée sans échappement, à chaque chargement de la page, le browser interprète `<script>alert('XSS')</script>` comme du HTML valide et exécute le JS
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?> ·` =>  `<script>alert('XSS')</script>`: e() appelle htmlspecialchars avec ENT_QUOTES qui convertit <, >, &, " et ' en entités HTML (`&lt;, &gt;, ...`), donc le texte s'affiche tel quel sans être interprété comme du HTML/JS

---

## 5. Journal IA

aucun usage

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Warning : Undefined array key "equipement" in M1-Lab_Equipment_Checkout\seance-02\formulaire.php on line 14 | No fallback value if the no parameter `Equipement` in the URL | Added a fallback value (0) | Add a fallback/default value when smth might not be always provided |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : Réutiliser `header.php`, `footer.php` et `functions.php` dans `inc/`. Exécuter une seule requête de regroupement (`GROUP BY etat` avec `COUNT(*) as total`) puis boucler sur les résultats pour remplir un tableau de paires `key:value` où key est `etat` et value le total. Afficher le compte de chaque état dans des cards
- **Résultat** : `journal\seance-02\captures\Dashboard-index.png`
- **Limites constatées** : -

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET pour find(ou read)/search; Post pour create/update/delete; Dans l'application, GET est utilisé pour prendre les valeurs des paramètres dans l'URL (comme l'ID de l'equipement); POST est utilisé dans le formulaire d'emprunt

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Pour éviter les injections SQL. Lorsque la requête est préparée puis accompagnée de `execute`, la structure de la requête reste intacte et le paramètre passé à `execute` est interprété comme du simple texte au lieu d'une suite de la requête

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Permet d'éviter les failles XSS en remplaçant les caractères spéciaux en des entités HTML comme `&lt;` pour `<` par exemple

**4. Pourquoi rediriger après un POST réussi ?**

> Pour éviter qu'un refresh via F5 renvoie le formulaire une seconde fois et crée un doublon

**5. Différence entre `include` et `require`**

> Lorsque le fichier est introuvable, le premier affiche un warning alors que le second provoque un fatal error

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> - SQL, validation, la logique métier et le HTML sont mélangés dans le même fichier
> - Certaines fonctions définies dans une page ne sont pas réutilisables ailleurs (validate(), getEquipementIdFromRef(), getEquipement()) et certaines lignes sont répétées au début de chaque page (require de db.php puis connecter()).

---

## 9. Bilan

- **Une notion maintenant claire** : Injection SQL et Failles XSS
- **Une notion encore floue** : PDO. Les méthodes courantes (`query()`, `prepare() + execute()`, `fetchAll()`) sont assez claires mais PDO propose beaucoup d'autres méthodes et options we haven't used yet. Hard to say what is available and if one does the job more efficiently than the other
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : -
- **Part du travail assistée par l'IA** (estimation en %) : 0
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Les requêtes SQL concernant une table en particulier sont éparpillées dans les pages au lieu d'être regroupées au même endroit (chercher un équipement par id ou par référence, lister les équipements)
  2. Les noms de pages sont écrits en dur à plusieurs endroits (`liste.php`, `detail.php?id=`, `formulaire.php?equipement=`)
  3. La liste des états est répétée à plusieurs endroits (la contrainte CHECK du SQL et le tableau ETATS). Ajouter un état would require an update in all these places
- **Question à poser en début de séance 3** : -

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
