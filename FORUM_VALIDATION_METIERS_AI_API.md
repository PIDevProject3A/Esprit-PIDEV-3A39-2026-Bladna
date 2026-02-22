# Partie Forum – Métiers simples, métiers avancés, AI et API (validation)

Réponse à donner au prof : **quels sont les métiers simples, les métiers avancés, et les AI/API utilisés dans la partie Forum.**

---

## 1. Métiers SIMPLES (partie forum)

Ce sont les **repositories** (accès aux données) et les **objets métier simples** sans logique complexe ni appel externe.

| Métier simple | Fichier | Rôle |
|---------------|---------|------|
| **ForumTopicRepository** | `Repository/ForumTopicRepository.php` | Requêtes sur les sujets : sujets approuvés, en attente, par auteur, avec filtres (statut, catégorie, ordre), recherche par mots-clés dans titre/contenu. |
| **ForumResponseRepository** | `Repository/ForumResponseRepository.php` | Requêtes sur les réponses : par sujet, approuvées, en attente, par auteur, avec filtres (statut, sujet, ordre). |
| **ForumCategoryRepository** | `Repository/ForumCategoryRepository.php` | Accès aux catégories du forum (findAll, find, etc.) – CRUD basique. |
| **ForumSpamCheckResult** | `Service/Forum/ForumSpamCheckResult.php` | Objet résultat du contrôle anti-spam (ok ou spam + liste de raisons) – pas de logique, juste des données. |

**EventRepository** est utilisé **par l’assistant forum** (liste des événements) mais fait partie du métier **Events**, pas du métier Forum : tu peux dire « le forum s’appuie sur EventRepository pour afficher les vrais événements dans le chatbot ».

---

## 2. Métiers AVANCÉS (partie forum)

Ce sont les **services** avec logique métier complexe, règles métier élaborées ou appels à des API / IA.

| Métier avancé | Fichier | Rôle |
|---------------|---------|------|
| **ForumAssistantService** | `Service/Forum/ForumAssistantService.php` | Chatbot du forum : réponses prédéfinies, **listes réelles** (événements + sujets depuis la BDD), détection « mon idée existe déjà ? » (sujets similaires), **contexte RAG** (sujets pertinents), appel **OpenAI** pour les réponses en langage naturel. |
| **ForumSpamChecker** | `Service/Forum/ForumSpamChecker.php` | Détection spam/abus : **règles métier** (nombre de liens, majuscules, mots interdits, caractères répétés) + **modération IA** via **API OpenAI Moderation** (si clé API configurée). Utilisé à la création/édition de sujets et de réponses. |
| **ForumEmbeddingService** | (injecté dans ForumAssistantService si présent) | **Recherche sémantique** sur les sujets (embeddings) : pour le RAG du chatbot et pour « sujets similaires / mon idée existe déjà ». Métier avancé car basé sur de l’IA (vecteurs, similarité). |

---

## 3. AI utilisées (partie forum)

| AI | Où | Rôle |
|----|-----|------|
| **OpenAI GPT (Chat Completions)** | `ForumAssistantService::askOpenAi()` | Génère les réponses du **chatbot** en langage naturel à partir de la question et du contexte (événements + sujets du forum = RAG). |
| **OpenAI Moderation** | `ForumSpamChecker::checkWithOpenAIModeration()` | Détecte contenus inappropriés (harcèlement, haine, violence, etc.) sur les **sujets** et **réponses** avant publication. |
| **Recherche sémantique (embeddings)** | `ForumEmbeddingService` (si présent) | Trouve les sujets **par sens** (similarité) pour le RAG et pour « mon idée / sujet similaire existe déjà ». |

---

## 4. API utilisées (partie forum)

Toutes les API utilisées dans le forum sont **OpenAI** (appelées avec `HttpClient`).

| API | URL | Utilisation |
|-----|-----|-------------|
| **OpenAI Chat Completions** | `https://api.openai.com/v1/chat/completions` | Réponses du **Forum Assistant** (modèle type GPT). |
| **OpenAI Moderation** | `https://api.openai.com/v1/moderations` | **ForumSpamChecker** : modération automatique du contenu (sujets et réponses). |

**Pas d’autre API externe** dans la partie forum (pas de Google, Stripe, etc.).  
Si tu as un **ForumEmbeddingService** qui appelle l’API **OpenAI Embeddings** (`/v1/embeddings`), tu peux ajouter : **OpenAI Embeddings** pour la recherche sémantique des sujets.

---

## 5. Résumé à dire au prof (partie forum)

- **Métiers simples** : `ForumTopicRepository`, `ForumResponseRepository`, `ForumCategoryRepository`, `ForumSpamCheckResult` (repositories + objet résultat simple).
- **Métiers avancés** : `ForumAssistantService` (chatbot + RAG + listes réelles + « idée existe déjà »), `ForumSpamChecker` (règles + modération IA), éventuellement `ForumEmbeddingService` (recherche sémantique).
- **AI** : OpenAI GPT (chatbot), OpenAI Moderation (contenu inapproprié), recherche sémantique par embeddings (si utilisée).
- **API** : OpenAI (Chat Completions + Moderation, et éventuellement Embeddings).

Bonne validation.
