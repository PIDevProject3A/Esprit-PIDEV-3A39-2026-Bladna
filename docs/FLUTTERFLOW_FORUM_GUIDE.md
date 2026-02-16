# Guide : Partie Forum dans FlutterFlow (validation 20 points)

Ce guide te permet de faire ta **partie forum** dans FlutterFlow en visant chaque critère de la grille d’évaluation.

---

## Rappel de la grille (20 points)

| Critère | Description | Points |
|---------|-------------|--------|
| **UI / UX** | Qualité de l’interface, ergonomie, respect des bonnes pratiques de design | 6 |
| **Navigation & Actions** | Cohérence de la navigation, boutons et interactions fonctionnels | 5 |
| **Contrôle de saisie** | Gestion correcte des entrées (formats, contraintes, erreurs) | 3 |
| **CRUD** | Create, Read, Update, Delete correctement implémentés | 4 |
| **Originalité / Bonus** | Fonctionnalités supplémentaires pertinentes | 2 |

---

## 1. Modèle de données (pour le CRUD)

À créer dans FlutterFlow (Firestore ou ton backend) :

### Collections / tables

- **ForumCategory**
  - `name` (string)
  - `slug` (string, optionnel)
  - `description` (string, optionnel)

- **ForumTopic**
  - `title` (string)
  - `content` (string)
  - `author` (référence User)
  - `category` (référence ForumCategory)
  - `createdAt` (timestamp)
  - `updatedAt` (timestamp, optionnel)
  - `status` (string : "pending" | "approved" | "rejected") — si tu fais de la modération

- **ForumReply** (ou ForumResponse)
  - `content` (string)
  - `author` (référence User)
  - `topic` (référence ForumTopic)
  - `createdAt` (timestamp)
  - `updatedAt` (timestamp, optionnel)
  - `status` (string, optionnel, si modération)

Tu peux t’inspirer de la structure de ton projet Symfony (ForumCategory, ForumTopic, ForumResponse).

---

## 2. CRUD (4 points) — À faire en premier

Pour chaque entité, prévoir les opérations suivantes.

### Create
- **Sujet** : écran "Nouveau sujet" avec formulaire (titre, contenu, catégorie) → bouton Enregistrer → écriture en base.
- **Réponse** : sur l’écran détail d’un sujet, formulaire "Répondre" → enregistrement d’une réponses liée au topic.
- **Catégories** : si tu gères les catégories côté app, écran de création (nom, etc.) réservé par ex. à l’admin.

### Read
- **Liste des sujets** : écran qui lit les topics (filtrés par catégorie si tu veux), tri par date.
- **Détail d’un sujet** : écran qui affiche un topic + la liste de ses réponses (lecture des réponses liées au topic).

### Update
- **Modifier un sujet** : écran ou bottom sheet "Modifier le sujet" (titre, contenu, catégorie) → sauvegarde en base (même document ou même collection).
- **Modifier une réponse** : idem pour une réponse (uniquement pour l’auteur si tu gères les rôles).

### Delete
- **Supprimer un sujet** : bouton Supprimer (avec confirmation) → suppression du document topic (et éventuellement des réponses associées selon tes règles).
- **Supprimer une réponse** : bouton Supprimer sur une réponse → suppression du document.

Conseil : une action par opération (Create Topic, Update Topic, Delete Topic, Create Reply, etc.) pour garder la logique claire et montrer que le CRUD est bien implémenté.

---

## 3. Contrôle de saisie (3 points)

Objectif : **formats, contraintes, messages d’erreur clairs**.

### Où l’appliquer
- Formulaire "Nouveau sujet" : titre, contenu, catégorie.
- Formulaire "Répondre" : contenu.
- Formulaire "Modifier sujet" / "Modifier réponse" : mêmes champs.

### À faire dans FlutterFlow
- **Champs obligatoires** : titre et contenu non vides.
- **Longueurs** : par ex. titre entre 5 et 255 caractères, contenu minimum 10 caractères, réponse minimum 3 caractères (comme dans ton Symfony).
- **Validation** : utiliser les validators / conditions dans FlutterFlow (ou custom logic) pour :
  - vérifier avant d’envoyer en base,
  - afficher un message d’erreur sous le champ ou en snackbar/dialog.
- **Format** : si tu acceptes email ou URL dans un champ, ajouter une validation de format et un message d’erreur si invalide.

Exemple à montrer à l’évaluateur : soumettre le formulaire avec un titre trop court → un message d’erreur s’affiche et l’enregistrement ne se fait pas.

---

## 4. Navigation & Actions (5 points)

### Navigation cohérente
- **Menu / drawer** : un item "Forum" qui mène à la liste des sujets.
- **Liste des sujets** → clic sur un sujet → **Détail du sujet** (avec réponses).
- **Détail du sujet** → bouton "Répondre" → formulaire de réponse (même page ou écran dédié).
- **Liste des sujets** → bouton "Nouveau sujet" → écran **Créer un sujet**.
- Depuis le détail d’un sujet : **Modifier** / **Supprimer** (si auteur) avec retour à la liste ou au détail selon ton UX.

Tu peux ajouter : "Mes sujets", "Mes réponses", filtres par catégorie, etc.

### Boutons et interactions
- Chaque bouton a une **action** claire : navigation, enregistrement, suppression, ouverture de formulaire.
- **États de chargement** : pendant Create/Update/Delete, afficher un indicateur (spinner) ou désactiver le bouton.
- **Retour arrière** : cohérent (flèche ou bouton Retour qui ramène à l’écran précédent).

---

## 5. UI / UX (6 points)

### Qualité de l’interface
- **Lisibilité** : titres, corps de texte, hiérarchie claire (taille, graisse).
- **Espacement** : padding/margin réguliers, listes aérées (cartes ou lignes pour chaque sujet/réponse).
- **Couleurs** : palette limitée et cohérente (ex. une couleur principale pour les boutons d’action, une pour les alertes).

### Ergonomie
- **Liste des sujets** : aperçu du titre, auteur, date, éventuellement catégorie et nombre de réponses.
- **Détail sujet** : titre en évidence, contenu lisible, réponses bien séparées (auteur, date, contenu).
- **Formulaires** : labels au-dessus des champs, placeholders utiles, bouton de soumission visible (ex. "Créer", "Répondre", "Enregistrer").

### Bonnes pratiques
- **Feedback** : après Create/Update/Delete, un message de succès (snackbar ou dialog) et un retour à la liste ou au détail.
- **Gestion d’erreur** : en cas d’échec (réseau, validation), afficher un message compréhensible.
- **États vides** : liste vide = message du type "Aucun sujet. Créez le premier !" au lieu d’un écran vide.

---

## 6. Originalité / Bonus (2 points)

Quelques idées en lien avec ce que tu as fait en Symfony :

- **Recherche** : champ de recherche sur la liste des sujets (par titre ou contenu).
- **Filtres** : par catégorie, par date.
- **Chatbot / assistant** : une petite FAQ ou un bouton "Aide" qui ouvre un assistant (réponses prédéfinies ou API) pour expliquer le forum, les événements, etc.
- **Modération** : statuts "en attente / approuvé / refusé" avec écran admin pour valider ou supprimer.
- **Indicateurs** : nombre de réponses par sujet, "dernier message le …".
- **Pull-to-refresh** sur la liste des sujets.

Choisir 1 ou 2 fonctionnalités bien réalisées vaut mieux que plusieurs à moitié faites.

---

## Ordre de travail recommandé

1. **Modèle de données** : créer les collections (ForumCategory, ForumTopic, ForumReply) dans Firestore / backend.
2. **CRUD** : écran liste + détail + créer sujet + créer réponse + modifier + supprimer (sujet et réponse).
3. **Contrôle de saisie** : ajouter les validations et messages d’erreur sur tous les formulaires.
4. **Navigation** : vérifier les liens, les retours, et que chaque bouton déclenche la bonne action.
5. **UI/UX** : améliorer visuel, espacements, feedback, états vides.
6. **Bonus** : ajouter une ou deux fonctionnalités (recherche, filtre, assistant, etc.).

---

## Checklist rapide avant rendu

- [ ] Liste des sujets (Read)
- [ ] Détail d’un sujet + liste des réponses (Read)
- [ ] Créer un sujet (Create) avec validation
- [ ] Créer une réponse (Create) avec validation
- [ ] Modifier un sujet / une réponse (Update) avec validation
- [ ] Supprimer un sujet / une réponse (Delete) avec confirmation
- [ ] Messages d’erreur visibles si champs invalides
- [ ] Navigation claire (Forum → détail → répondre / nouveau sujet)
- [ ] Boutons fonctionnels et feedback (succès / erreur)
- [ ] Au moins une fonctionnalité bonus (recherche, filtre, assistant, etc.)

En suivant ce guide, tu couvres les 5 critères de la grille pour ta partie forum dans FlutterFlow. Si tu me dis sur quel point tu bloques (CRUD, validation, navigation, UI ou bonus), je peux détailler étape par étape pour FlutterFlow (écrans, champs, actions à configurer).
