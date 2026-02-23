# Partie Forum – Analyse détaillée : métiers simples, métiers avancés, AI, API (avec emplacements précis)

---

## 1. MÉTIERS SIMPLES – Emplacements précis

Les métiers simples = **repositories** (accès BDD, requêtes métier) + **objets valeur** sans logique complexe.

| Métier simple | Fichier (chemin complet) | Classe / Méthodes | Rôle |
|---------------|--------------------------|-------------------|------|
| **ForumTopicRepository** | `Web/src/Repository/ForumTopicRepository.php` | Classe lignes 14-126. Méthodes : `findApprovedTopics()` (24-31), `findPendingTopics()` (37-44), `findByAuthor()` (50-56), `findByAuthorWithFilters()` (63-86), `findApprovedTopicsContaining()` (95-124) | Requêtes sujets : approuvés, en attente, par auteur, avec filtres statut/catégorie/ordre, recherche par mots-clés titre/contenu. |
| **ForumResponseRepository** | `Web/src/Repository/ForumResponseRepository.php` | Classe lignes 14-102. Méthodes : `findApprovedByTopic()` (24-35), `findByTopic()` (39-46), `findPendingResponses()` (52-59), `findByAuthor()` (65-72), `findByAuthorWithFilters()` (78-101) | Requêtes réponses : par sujet, approuvées, en attente, par auteur, avec filtres. |
| **ForumCategoryRepository** | `Web/src/Repository/ForumCategoryRepository.php` | Classe lignes 12-18. Hérite de `ServiceEntityRepository` → `findAll()`, `find()`, etc. | Accès CRUD basique aux catégories. |
| **ForumSpamCheckResult** | `Web/src/Service/Forum/ForumSpamCheckResult.php` | Classe lignes 8-36. Méthodes : `isSpam()`, `getReasons()`, `ok()`, `spam()` | Objet résultat du contrôle anti-spam (pas d’appel externe, pas de logique métier lourde). |

**Utilisation des repositories dans les contrôleurs :**

- **ForumController** (`Web/src/Controller/Forum/ForumController.php`) :  
  - `ForumTopicRepository` : lignes 26-28 (index), 59-78 (myTopics), 83, 91, 379, 402, 411.  
  - `ForumResponseRepository` : lignes 153-159 (showTopic), 171-181 (replyTopic), 378-394, 402.  
  - `ForumCategoryRepository` : lignes 60, 91 (myTopics).
- **AdminForumController** (`Web/src/Controller/Admin/AdminForumController.php`) :  
  - `ForumTopicRepository` : lignes 20-25, 34-52, 52-69.  
  - `ForumResponseRepository` : lignes 71-78, 96-114, 114-131, 132-140.
- **AdminCategoryController** : `ForumCategoryRepository` pour CRUD catégories.

---

## 2. MÉTIERS AVANCÉS – Emplacements précis

Les métiers avancés = **services** avec logique complexe, règles métier élaborées ou appels API/IA.

| Métier avancé | Fichier | Classe / Méthodes | Rôle |
|---------------|---------|-------------------|------|
| **ForumAssistantService** | `Web/src/Service/Forum/ForumAssistantService.php` | Classe lignes 13-408. **Méthodes principales :** `answer()` (73-131), `tryListEvents()` (133-175), `tryListRecentTopics()` (177-230), `trySuggestSimilarTopics()` (232-294), `askOpenAi()` (296-324), `buildForumContext()` (339-363), `buildEventsContext()` (371-385), `buildSystemPrompt()` (390-402) | Chatbot : réponses prédéfinies, listes réelles (événements + sujets), « mon idée existe déjà ? » (embeddings ou mots-clés), **RAG** (contexte sujets + événements), **appel OpenAI** pour réponses en langage naturel. |
| **ForumSpamChecker** | `Web/src/Service/Forum/ForumSpamChecker.php` | Classe lignes 12-159. **Méthodes :** `checkTopic()` (35-48), `checkResponse()` (51-63), `runRules()` (67-107), `checkWithOpenAIModeration()` (110-157) | Règles anti-spam (liens, majuscules, mots interdits, répétitions) + **modération IA** via API OpenAI Moderation. |
| **ForumEmbeddingService** (si présent dans le projet) | Injecté dans `ForumAssistantService` (ligne 23). Utilisé lignes 256-257 et 346-347 dans `ForumAssistantService` | `findSimilarTopics($question, $limit)` | Recherche sémantique (embeddings) pour RAG et « sujets similaires / mon idée existe déjà ». |

**Où sont appelés les métiers avancés :**

- **ForumAssistantService** :  
  - `Web/src/Controller/Forum/ForumController.php` : méthode `assistant()` lignes 36-52, appel `$assistant->answer($question)` ligne 44.
- **ForumSpamChecker** :  
  - `ForumController.php` : `newTopic()` ligne 125 `$spamChecker->checkTopic(...)`, `replyTopic()` ligne 202 `$spamChecker->checkResponse(...)`, `editTopic()` ligne 248, `editResponse()` ligne 311.

---

## 3. AI UTILISÉES – Emplacements précis

| AI | Fichier | Lignes / Méthode | Rôle |
|----|---------|-------------------|------|
| **OpenAI GPT (Chat Completions)** | `Web/src/Service/Forum/ForumAssistantService.php` | Méthode `askOpenAi()` : **lignes 296-324**. Appel API **ligne 303** : `$this->httpClient->request('POST', 'https://api.openai.com/v1/chat/completions', ...)`. Utilisation de la réponse lignes 319-320. Déclencheur : `answer()` lignes 112-114 (`$this->askOpenAi($question)`) | Génère les réponses du chatbot en langage naturel (modèle `gpt-4o-mini`), avec contexte RAG (événements + sujets forum). |
| **OpenAI Moderation** | `Web/src/Service/Forum/ForumSpamChecker.php` | Méthode `checkWithOpenAIModeration()` : **lignes 110-157**. Appel API **ligne 116** : `$this->httpClient->request('POST', 'https://api.openai.com/v1/moderations', ...)`. Appelée depuis `checkTopic()` ligne 43 et `checkResponse()` ligne 58 | Détecte contenus inappropriés (harassment, hate, self-harm, sexual, violence) sur sujets et réponses. |
| **Recherche sémantique (embeddings)** | `ForumAssistantService` utilise `ForumEmbeddingService` (injection ligne 23) | **Lignes 256-257** dans `trySuggestSimilarTopics()` : `$this->embeddingService->findSimilarTopics($question, 8)`. **Lignes 346-347** dans `buildForumContext()` : `$this->embeddingService->findSimilarTopics($question, 10)` | Trouve les sujets par similarité de sens (pour RAG et « mon idée existe déjà ? »). *Si le service n’existe pas dans le projet, seul le fallback par mots-clés est utilisé (ForumTopicRepository::findApprovedTopicsContaining, ligne 268).* |

---

## 4. API UTILISÉES – Emplacements précis

| API | URL | Fichier | Ligne(s) exacte(s) | Utilisation |
|-----|-----|---------|---------------------|-------------|
| **OpenAI Chat Completions** | `https://api.openai.com/v1/chat/completions` | `Web/src/Service/Forum/ForumAssistantService.php` | **303** (dans `askOpenAi()`) | Réponses du Forum Assistant (GPT). |
| **OpenAI Moderation** | `https://api.openai.com/v1/moderations` | `Web/src/Service/Forum/ForumSpamChecker.php` | **116** (dans `checkWithOpenAIModeration()`) | Modération automatique du contenu (sujets et réponses). |

**Remarque :** Aucune autre API externe n’est appelée dans la partie forum. Le `HttpClient` Symfony est utilisé uniquement pour ces deux endpoints OpenAI.

---

## 5. Récapitulatif par fichier (partie forum)

| Fichier | Contient | Type |
|---------|----------|------|
| `Web/src/Repository/ForumTopicRepository.php` | Requêtes sujets (dont recherche par mots-clés) | **Métier simple** |
| `Web/src/Repository/ForumResponseRepository.php` | Requêtes réponses (dont filtres auteur/statut/sujet) | **Métier simple** |
| `Web/src/Repository/ForumCategoryRepository.php` | Accès catégories | **Métier simple** |
| `Web/src/Service/Forum/ForumSpamCheckResult.php` | Objet résultat anti-spam | **Métier simple** |
| `Web/src/Service/Forum/ForumAssistantService.php` | Chatbot, RAG, listes réelles, « idée existe déjà », **appel API OpenAI Chat** | **Métier avancé** + **AI** + **API** |
| `Web/src/Service/Forum/ForumSpamChecker.php` | Règles anti-spam + **appel API OpenAI Moderation** | **Métier avancé** + **AI** + **API** |
| `Web/src/Controller/Forum/ForumController.php` | Utilise les repositories et les deux services (assistant, spam checker) | Contrôleur (orchestration) |
| `Web/src/Controller/Admin/AdminForumController.php` | Utilise les repositories forum (sujets, réponses) | Contrôleur admin |
| `Web/src/Controller/Admin/AdminCategoryController.php` | Utilise ForumCategoryRepository + ForumCategoryType | Contrôleur admin |

---

Bonne validation.
