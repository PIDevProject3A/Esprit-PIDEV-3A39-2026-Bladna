# Forum Bladna – Parties AI et parties avancées (validation)

Document pour la validation : ce qui relève de l’**IA** et ce qui relève des **fonctionnalités avancées** dans la partie Forum.

---

## Partie AI (Intelligence artificielle)

### 1. Assistant / Chatbot forum (Forum Assistant)
- **Route** : `/forum/assistant`
- **Fichiers** : `ForumAssistantService.php`, `ForumController::assistant()`, `forum/assistant.html.twig`
- **Rôle** : Répond aux questions sur le forum, les événements, les dons, le recyclage, etc.
- **Fonctionnalités IA** :
  - **OpenAI (GPT)** : si `OPENAI_API_KEY` est configurée, réponses en langage naturel avec contexte (événements + sujets du forum).
  - **RAG (Retrieval-Augmented Generation)** : le contexte envoyé à OpenAI est construit à partir des **sujets du forum** pertinents (recherche sémantique si embeddings, sinon sujets récents).
  - **« Mon idée existe déjà ? »** : quand l’utilisateur pose une idée de sujet, le bot indique si des **sujets similaires** existent (recherche sémantique via **embeddings** si disponible, sinon recherche par **mots-clés** dans titres/contenus).
- **Données réelles** : listes d’événements et de sujets depuis la BDD (pas de réponses fictives).

### 2. Recherche sémantique (embeddings) – si service présent
- **Service** : `ForumEmbeddingService` (injecté dans `ForumAssistantService`).
- **Rôle** : Recherche de sujets **par sens** (similarité sémantique), pas seulement par mots-clés.
- **Utilisation** : RAG du chatbot (citer les bons sujets) + détection « sujet similaire / mon idée existe déjà ».

### 3. Modération automatique (OpenAI Moderation API)
- **Fichier** : `ForumSpamChecker.php`
- **Rôle** : Détection des contenus inappropriés (harcèlement, haine, violence, contenu sexuel, etc.) via l’**API OpenAI Moderation**.
- **Utilisation** : Avant publication d’un **sujet** (titre + contenu) et d’une **réponse** ; si le contenu est signalé, il est refusé avec un message explicite.
- **Condition** : Utilisée uniquement si `OPENAI_API_KEY` est définie.

---

## Partie avancée (hors IA pure)

### 1. Modération manuelle (workflow approuvé / rejeté / en attente)
- **Statuts** : `PENDING`, `APPROVED`, `REJECTED` (sujets et réponses).
- **Côté utilisateur** : création / édition → statut `PENDING` ; visibilité uniquement pour les sujets/réponses `APPROVED`.
- **Côté admin** : approbation ou rejet des sujets et réponses (controllers admin forum).

### 2. Détection de spam (règles métier)
- **Fichier** : `ForumSpamChecker.php`
- **Règles** : trop de liens, répétition de caractères, trop de majuscules, mots interdits (liste configurable).
- **Utilisation** : sur création/édition de **sujet** et de **réponse** ; en complément de l’IA (modération OpenAI) si la clé API est présente.

### 3. Filtres avancés « Mes sujets » / « Mes réponses »
- **Routes** : `/forum/my-topics`, `/forum/my-responses`
- **Filtres** : par **statut** (pending, approved, rejected), par **catégorie** (my-topics), par **sujet** (my-responses), ordre (date asc/desc).
- **Repository** : `findByAuthorWithFilters()` (topics), équivalent pour les réponses.

### 4. Recherche par mots-clés (sujets)
- **Repository** : `ForumTopicRepository::findApprovedTopicsContaining($search, $maxResults)`.
- **Rôle** : recherche dans **titre** et **contenu** des sujets approuvés (pour l’assistant « mon idée existe déjà ? » quand les embeddings ne sont pas disponibles).

### 5. Sécurité formulaire
- Champ **honeypot** (ex. `website`) pour limiter le spam bots ; si rempli, soumission refusée.
- **CSRF** sur toutes les actions POST (création, édition, suppression).

### 6. Gestion des catégories
- **Admin** : CRUD des catégories du forum.
- **Utilisateur** : choix de la catégorie à la création d’un sujet ; filtrage « Mes sujets » par catégorie.

---

## Récap pour l’oral (validation)

- **AI** : (1) Chatbot forum avec OpenAI + RAG + « mon idée existe déjà ? » (embeddings ou mots-clés), (2) recherche sémantique si embeddings, (3) modération automatique OpenAI (sujets et réponses).
- **Avancé** : modération manuelle (statuts), anti-spam par règles, filtres « Mes sujets » / « Mes réponses », recherche par mots-clés, honeypot + CSRF, catégories.

Bonne validation.
