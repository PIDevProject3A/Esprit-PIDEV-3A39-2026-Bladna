# 📋 Backlog - Module Forum

## 🎯 Vue d'ensemble
Module de forum complet avec système de modération pour la plateforme Bladna. Permet aux utilisateurs de créer des sujets de discussion, répondre aux sujets, et aux administrateurs de modérer le contenu avant publication.

---

## ✅ Fonctionnalités Implémentées

### 1. 🗂️ Gestion des Entités

#### 1.1 ForumCategory (Catégories)
- ✅ Création de l'entité avec relations
- ✅ Champs : `id`, `name`, `slug`, `description`
- ✅ Relation OneToMany avec ForumTopic
- ✅ Validation : nom obligatoire (3-255 caractères)

#### 1.2 ForumTopic (Sujets de discussion)
- ✅ Création de l'entité avec relations
- ✅ Champs : `id`, `title`, `content`, `author`, `category`, `relatedEvent`, `status`, `createdAt`, `updatedAt`
- ✅ Relations :
  - ManyToOne avec User (auteur)
  - ManyToOne avec ForumCategory
  - ManyToOne avec Event (optionnel)
  - OneToMany avec ForumPost
- ✅ Validation :
  - Titre obligatoire (5-255 caractères)
  - Contenu obligatoire (minimum 10 caractères)
  - Catégorie obligatoire

#### 1.3 ForumPost (Réponses)
- ✅ Création de l'entité avec relations
- ✅ Champs : `id`, `content`, `author`, `topic`, `status`, `createdAt`, `updatedAt`
- ✅ Relations :
  - ManyToOne avec User (auteur)
  - ManyToOne avec ForumTopic
- ✅ Validation :
  - Contenu obligatoire (minimum 3 caractères)

#### 1.4 ForumStatus (Enum)
- ✅ Enum avec 3 valeurs : `PENDING`, `APPROVED`, `REJECTED`
- ✅ Utilisé pour la modération des topics et posts

---

### 2. 👥 Fonctionnalités Utilisateur

#### 2.1 ForumTopic (Sujets)

**CRUD Complet :**
- ✅ **Create** : Créer un nouveau sujet (`/forum/topic/new`)
  - Formulaire avec titre, contenu, catégorie
  - Statut automatique : PENDING
  - Redirection vers la liste après création
  
- ✅ **Read** : 
  - Liste publique des sujets approuvés (`/forum`)
  - Détail d'un sujet (`/forum/topic/{id}`)
  - Mes sujets avec filtres (`/forum/my-topics`)
  
- ✅ **Update** : Modifier un sujet (`/forum/topic/{id}/edit`)
  - Seulement pour l'auteur du sujet
  - Retour en PENDING après modification
  
- ✅ **Delete** : Supprimer un sujet (`/forum/topic/{id}/delete`)
  - Seulement pour l'auteur du sujet
  - Protection CSRF

**Fonctionnalités supplémentaires :**
- ✅ Filtres dans "Mes sujets" :
  - Par statut (tous, en attente, approuvé, refusé)
  - Par catégorie
  - Par date (plus récent/plus ancien)
- ✅ Statistiques personnelles (total, en attente, approuvés, refusés)
- ✅ Design moderne avec cartes interactives
- ✅ Bouton "Répondre" sur chaque topic dans la liste

#### 2.2 ForumPost (Réponses)

**CRUD Complet :**
- ✅ **Create** : Répondre à un sujet
  - Formulaire dans la page de détail du sujet
  - Statut automatique : PENDING
  - Redirection vers `/forum` après envoi
  
- ✅ **Read** : 
  - Affichage dans la page de détail du sujet
  - Mes réponses avec filtres (`/forum/my-posts`)
  
- ✅ **Update** : Modifier une réponse (`/forum/post/{id}/edit`)
  - Seulement pour l'auteur de la réponse
  - Retour en PENDING après modification
  
- ✅ **Delete** : Supprimer une réponse (`/forum/post/{id}/delete`)
  - Seulement pour l'auteur de la réponse
  - Protection CSRF

**Fonctionnalités supplémentaires :**
- ✅ Filtres dans "Mes réponses" :
  - Par statut
  - Par sujet
  - Par date
- ✅ Statistiques personnelles
- ✅ Boutons edit/delete visibles sur les réponses de l'utilisateur

---

### 3. 🛡️ Fonctionnalités Admin

#### 3.1 Modération ForumTopic

- ✅ Liste des sujets en attente (`/admin/forum/topics`)
- ✅ Approuver un sujet (`/admin/forum/topic/{id}/approve`)
- ✅ Refuser un sujet (`/admin/forum/topic/{id}/reject`)
- ✅ Statistiques (en attente, total)
- ✅ Interface avec tableau professionnel
- ✅ Lien vers le sujet pour prévisualisation

#### 3.2 Modération ForumPost

- ✅ Liste des réponses (`/admin/forum/posts`)
- ✅ Approuver une réponse (`/admin/forum/post/{id}/approve`)
- ✅ Refuser une réponse (`/admin/forum/post/{id}/reject`)
- ✅ **Supprimer une réponse** (`/admin/forum/post/{id}/delete`)
- ✅ Filtres par statut (toutes, en attente, approuvées, refusées)
- ✅ Statistiques complètes
- ✅ Interface professionnelle avec tableau
- ✅ Pas de possibilité de modifier (comme demandé)

#### 3.3 Gestion ForumCategory

- ✅ Liste des catégories (`/admin/forum/categories`)
- ✅ Créer une catégorie (`/admin/forum/categories/new`)
- ✅ Modifier une catégorie (`/admin/forum/categories/{id}/edit`)
- ✅ Supprimer une catégorie (`/admin/forum/categories/{id}/delete`)
  - Impossible si la catégorie contient des sujets
- ✅ Génération automatique du slug si vide

---

### 4. 🎨 Interface Utilisateur

#### 4.1 Page Forum Principal (`/forum`)
- ✅ Liste des sujets approuvés en cartes
- ✅ Design moderne avec hover effects
- ✅ Boutons "Mes sujets", "Mes réponses", "Nouveau sujet"
- ✅ Aperçu du contenu de chaque topic
- ✅ Compteur de réponses par topic
- ✅ Bouton "Répondre" sur chaque carte
- ✅ Badge de catégorie
- ✅ Métadonnées (auteur, date)

#### 4.2 Page Détail Sujet (`/forum/topic/{id}`)
- ✅ Affichage du sujet complet
- ✅ Liste des réponses approuvées
- ✅ Formulaire de réponse (si connecté)
- ✅ Boutons edit/delete sur les réponses de l'utilisateur
- ✅ Date de modification affichée si applicable
- ✅ Ancre `#reply-form` pour scroll automatique

#### 4.3 Page Mes Sujets (`/forum/my-topics`)
- ✅ Statistiques visuelles (4 cartes)
- ✅ Filtres avancés (statut, catégorie, date)
- ✅ Tableau avec toutes les informations
- ✅ Badges de statut colorés
- ✅ Actions (modifier, supprimer)
- ✅ Design professionnel

#### 4.4 Page Mes Réponses (`/forum/my-posts`)
- ✅ Statistiques visuelles
- ✅ Filtres (statut, sujet, date)
- ✅ Tableau avec contenu, sujet, statut
- ✅ Actions (modifier, supprimer)
- ✅ Design cohérent avec "Mes sujets"

---

### 5. 🔐 Sécurité & Validation

#### 5.1 Contrôle de Saisie (Validation Symfony)
- ✅ **ForumTopic** :
  - Titre : NotBlank, Length(5-255)
  - Contenu : NotBlank, Length(min=10)
  - Catégorie : NotNull
  
- ✅ **ForumPost** :
  - Contenu : NotBlank, Length(min=3)
  
- ✅ **ForumCategory** :
  - Nom : NotBlank, Length(3-255)

#### 5.2 Sécurité
- ✅ Protection CSRF sur tous les formulaires
- ✅ Vérification d'authentification (IS_AUTHENTICATED_FULLY)
- ✅ Vérification de propriété (auteur seulement)
- ✅ Vérification de rôle admin (ROLE_ADMIN)
- ✅ Routes protégées dans security.yaml

---

### 6. 📊 Repositories & Requêtes

#### 6.1 ForumTopicRepository
- ✅ `findApprovedTopics()` : Liste des sujets approuvés
- ✅ `findPendingTopics()` : Liste des sujets en attente
- ✅ `findByAuthor()` : Sujets d'un utilisateur
- ✅ `findByAuthorWithFilters()` : Sujets filtrés par utilisateur

#### 6.2 ForumPostRepository
- ✅ `findApprovedByTopic()` : Réponses approuvées d'un sujet
- ✅ `findPendingPosts()` : Liste des réponses en attente
- ✅ `findByAuthor()` : Réponses d'un utilisateur
- ✅ `findByAuthorWithFilters()` : Réponses filtrées par utilisateur

#### 6.3 ForumCategoryRepository
- ✅ Méthodes Doctrine standard (findAll, find, etc.)

---

### 7. 📝 Formulaires Symfony

#### 7.1 ForumTopicType
- ✅ Champs : title, content, category
- ✅ Placeholder pour catégorie
- ✅ Validation intégrée

#### 7.2 ForumPostType
- ✅ Champ : content
- ✅ Textarea avec placeholder
- ✅ Validation intégrée

#### 7.3 ForumCategoryType
- ✅ Champs : name, slug (optionnel), description (optionnel)
- ✅ Génération automatique du slug

---

### 8. 🎯 Routes Disponibles

#### Routes Publiques/Utilisateur
- `GET /forum` → Liste des sujets approuvés
- `GET /forum/my-topics` → Mes sujets (avec filtres)
- `GET /forum/my-posts` → Mes réponses (avec filtres)
- `GET /forum/topic/new` → Créer un sujet
- `GET|POST /forum/topic/{id}` → Voir un sujet + répondre
- `GET|POST /forum/topic/{id}/edit` → Modifier un sujet
- `POST /forum/topic/{id}/delete` → Supprimer un sujet
- `GET|POST /forum/post/{id}/edit` → Modifier une réponse
- `POST /forum/post/{id}/delete` → Supprimer une réponse

#### Routes Admin
- `GET /admin/forum/topics` → Modérer les sujets
- `POST /admin/forum/topic/{id}/approve` → Approuver un sujet
- `POST /admin/forum/topic/{id}/reject` → Refuser un sujet
- `GET /admin/forum/posts` → Modérer les réponses
- `POST /admin/forum/post/{id}/approve` → Approuver une réponse
- `POST /admin/forum/post/{id}/reject` → Refuser une réponse
- `POST /admin/forum/post/{id}/delete` → Supprimer une réponse (admin)
- `GET /admin/forum/categories` → Liste des catégories
- `GET|POST /admin/forum/categories/new` → Créer une catégorie
- `GET|POST /admin/forum/categories/{id}/edit` → Modifier une catégorie
- `POST /admin/forum/categories/{id}/delete` → Supprimer une catégorie

---

### 9. 🎨 Design & UX

#### 9.1 Thème Bladna
- ✅ Couleurs vertes (primary-green, dark-green, light-green)
- ✅ Bootstrap 5 intégré
- ✅ Bootstrap Icons
- ✅ Design responsive
- ✅ Cards avec shadow et hover effects

#### 9.2 Composants UI
- ✅ Cartes de statistiques avec icônes
- ✅ Tableaux avec hover effects
- ✅ Badges colorés pour les statuts
- ✅ Boutons groupés pour les actions
- ✅ Formulaires avec validation visuelle
- ✅ Messages flash avec icônes
- ✅ Filtres avec selects modernes

---

### 10. 📈 Statistiques & Métriques

#### Pour les Utilisateurs
- ✅ Nombre total de sujets créés
- ✅ Nombre de sujets en attente
- ✅ Nombre de sujets approuvés
- ✅ Nombre de sujets refusés
- ✅ Nombre total de réponses
- ✅ Nombre de réponses par statut

#### Pour les Admins
- ✅ Nombre de sujets en attente
- ✅ Nombre total de sujets
- ✅ Nombre de réponses en attente
- ✅ Nombre de réponses approuvées/refusées
- ✅ Nombre total de réponses

---

## 🔄 Flux de Travail

### Création d'un Sujet
1. Utilisateur crée un sujet → Statut : PENDING
2. Admin voit le sujet dans `/admin/forum/topics`
3. Admin approuve ou refuse
4. Si approuvé → Visible sur `/forum`
5. Si refusé → Non visible, mais l'utilisateur peut le voir dans "Mes sujets"

### Création d'une Réponse
1. Utilisateur répond à un sujet → Statut : PENDING
2. Admin voit la réponse dans `/admin/forum/posts`
3. Admin approuve ou refuse
4. Si approuvée → Visible dans le sujet
5. Redirection vers `/forum` après envoi

---

## 📋 Checklist de Test

### Tests Utilisateur
- [ ] Créer un sujet
- [ ] Voir mes sujets avec filtres
- [ ] Modifier un sujet
- [ ] Supprimer un sujet
- [ ] Répondre à un sujet
- [ ] Voir mes réponses avec filtres
- [ ] Modifier une réponse
- [ ] Supprimer une réponse
- [ ] Test validation (champs vides, trop courts)

### Tests Admin
- [ ] Voir les sujets en attente
- [ ] Approuver un sujet
- [ ] Refuser un sujet
- [ ] Voir les réponses en attente
- [ ] Approuver une réponse
- [ ] Refuser une réponse
- [ ] Supprimer une réponse
- [ ] Créer une catégorie
- [ ] Modifier une catégorie
- [ ] Supprimer une catégorie (vide)
- [ ] Essayer de supprimer une catégorie avec sujets (doit échouer)

---

## 🚀 Améliorations Futures Possibles

### Fonctionnalités Optionnelles
- [ ] Système de votes/likes sur les posts
- [ ] Citations de messages
- [ ] Recherche dans les sujets
- [ ] Tags sur les sujets
- [ ] Notifications pour nouvelles réponses
- [ ] Système de signalement
- [ ] Épingler des sujets importants
- [ ] Fermer/réouvrir des sujets
- [ ] Export des données du forum
- [ ] Statistiques avancées (graphiques)

---

## 📚 Technologies Utilisées

- **Framework** : Symfony 6.x
- **ORM** : Doctrine
- **Validation** : Symfony Validator
- **Templates** : Twig
- **Frontend** : Bootstrap 5, Bootstrap Icons
- **Architecture** : MVC (Model-View-Controller)

---

## 📝 Notes Techniques

- Toutes les entités utilisent des attributs PHP 8 (Attributes)
- Les relations Doctrine sont bidirectionnelles
- Le statut est géré via un Enum PHP 8
- Les formulaires utilisent Symfony Forms avec validation
- La sécurité est gérée via Symfony Security
- Les routes utilisent les Attributes de Symfony 6

---

**Date de création** : Février 2026  
**Dernière mise à jour** : Février 2026  
**Statut** : ✅ Complet et fonctionnel


