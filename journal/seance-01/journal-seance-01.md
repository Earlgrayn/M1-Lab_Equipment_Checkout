# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003082 |
| **Nom et prénom** | ANDRIAMANANTENA Ryan |
| **Date** | 21/12/26 |
| **Durée réelle** | |
| **Dépôt public** | |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 11:41 | 1 | Create repo + initial commit | None | |
| 11:53 | 1 | Pasted the provided code in the TP-seance-01.md | None | |
| 12:21 | 1 | Filled the blanks | Which html tag to use | Browsing www.w3schools.com/tags/ |
| 13:20 | 1 | Added the 3 other equipments | None | |
| 13:23 | 1 | Passed the List page to a validator | `<a>` is not allowed inside `<menu>` | Browsed w3schools once again, I forgor `<nav>` existed... |
| 13:43 | 1 | Réponses aux questions de Part 1 | Is there more to `thead/tbody` other than code readability | Recherche google |
| 13:55 | 2 | Pasted the provided code in the TP-seance-01.md | None | |
| 13:58 | 2 | Filled the blanks | None | |
| 14:01 | 2 | Réponses aux questions de Part 2 | None | |
| 14:21 | 3 | Adding Bootstrap cdn in list & form pages | None | |
| 14:25 | 3 | Styling the pages | Reading the Bootstrap doc, trying to figure out how we are supposed to use it | Forcing myself to read more (spent 3h adjusting and testing class names just to get an okayish result...yikes) |
| 17:44 | 4 | Testing responsiveness: Took screenshots of each pages at 360px, 768px, 1280px | None | |
| 17:50 | 4 | Réponses aux questions de Part 4 | None | |
| 17:53 | 5 | Built the detail page selon la maquette du TP-seance-01.md | None | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : 
> - `meta viewport`: viewport est la partie visible d'une page pour un user et dont la valeur varie selon l'appareil utilisé. En gros, elle sert à contrôler les dimensions et le scaling/la mise à l'échelle d'une page. Sans elle les mobile devices supposent qu'une page est conçue uniquement pour un affichage desktop et affiche la page en petit et dézoomé, donc elle est indispensable pour un responsive web design
> - `thead/tbody`: à mon avis, c'est surtout pour une question d'aisance de visibilité/lecture dans le code. Mais selon les recherches Google, les séparer permet de les manipuler de manière beaucoup plus flexible en terme de styling CSS, JS

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :
> - `id VS name`: de mémoire, les deux sont des identifiants. Le premier est destiné à être utilisé que par UN seul élément dans le document HTML alors que Le second sert à nommer un champ de formulaire et peut être partagé par plusieurs éléments. Réutiliser le même `id` dans le même document provoque une erreur
> - Celle utilisé en PHP est `name` car elle sert de clé pour `$_POST[]` et `$_GET[]`. Dans un formulaire, le browser envoie uniquement les valeurs des fields qui ont l'attribut `name`

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Elle se replie si la largeur est en dessous de 576px (`sm`) et la classe responsable de ce seuil est `navbar-expand-sm`

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
