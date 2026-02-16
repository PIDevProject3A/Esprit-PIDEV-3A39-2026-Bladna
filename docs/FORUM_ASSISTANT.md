# Forum Assistant (chatbot)

## Accès

- **URL** : `/forum/assistant`
- **Lien** : bouton « Forum Assistant » sur la page Forum (`/forum`)

## Fonctionnement

1. **Sans clé API** : réponses à partir d’un dictionnaire (mots-clés en anglais et français).
   - Forum : rules, create, reply, category, règles, créer, répondre, catégorie, etc.
   - Événements : event, events, événement, événements, where event, où événement.
   - Lieux : place, lieu, location, lieux, places.
   - Dons / recyclage : donation, don, recycling, recyclage, waste, déchet, collecte.
   - Aide : help, aide, hello, bonjour.

2. **Avec `OPENAI_API_KEY`** (dans `.env`) : si la question ne correspond à aucun mot-clé, elle est envoyée à OpenAI avec le **contexte des événements à venir** (nom, date, lieu) pour des réponses précises sur les événements et les lieux.

## Exemples de questions

- What events are there? / Quels événements il y a ?
- Where are the events? / Où sont les événements ?
- How do I create a topic? / Comment créer un sujet ?
- What are the forum rules? / Règles du forum
- Donations? / Dons
- Recycling, places / Recyclage, lieux

## Fichiers

- **Service** : `App\Service\Forum\ForumAssistantService`
- **Contrôleur** : `ForumController::assistant()`
- **Template** : `templates/forum/assistant.html.twig`
