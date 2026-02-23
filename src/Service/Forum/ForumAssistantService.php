<?php

namespace App\Service\Forum;

use App\Repository\EventRepository;
use App\Repository\ForumTopicRepository;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Forum Assistant (chatbot): answers about forum, events, places, donations, recycling, etc.
 * Uses predefined answers + optional OpenAI with real event data as context.
 */
final class ForumAssistantService
{
    /** @var array<string, string> keyword (lowercase) => answer */
    private array $predefined = [];

    public function __construct(
        private readonly ?HttpClientInterface $httpClient = null,
        #[\SensitiveParameter] private readonly ?string $openAiApiKey = null,
        private readonly ?EventRepository $eventRepository = null,
        private readonly ?ForumTopicRepository $forumTopicRepository = null,
        private readonly ?ForumEmbeddingService $embeddingService = null,
    ) {
        $this->predefined = [
            // Forum - list of topics (more specific, checked first in answer() via tryListTopics)
            // Forum
            'rules' => 'Forum rules: Be respectful, stay on topic, and avoid spam. Topics and replies are moderated before publication.',
            'règles' => 'Règles du forum : restez respectueux, restez dans le sujet et évitez le spam. Les sujets et réponses sont modérés avant publication.',
            'create' => 'To create a topic: click "New topic", choose a title, write your content, select a category, then click Create. Your topic will be visible after admin approval.',
            'créer' => 'Pour créer un sujet : cliquez sur "New topic", choisissez un titre, rédigez votre contenu, sélectionnez une catégorie puis cliquez sur Create. Votre sujet sera visible après approbation par l\'admin.',
            'topic' => 'A topic is a discussion thread. You can create one with "New topic" and reply to existing ones with "Reply".',
            'sujet' => 'Un sujet est un fil de discussion. Vous pouvez en créer un avec "New topic" et répondre aux sujets existants avec "Reply".',
            'reply' => 'To reply: open a topic and click "Reply to topic" or the Reply button. Write your message and send. Replies are moderated before they appear.',
            'répondre' => 'Pour répondre : ouvrez un sujet et cliquez sur "Reply to topic" ou le bouton Reply. Écrivez votre message et envoyez. Les réponses sont modérées avant affichage.',
            'category' => 'Categories help organize topics. Choose one when creating a topic. You can browse topics by category on the forum list.',
            'catégorie' => 'Les catégories organisent les sujets. Choisissez-en une lors de la création d\'un sujet. Vous pouvez parcourir les sujets par catégorie sur la liste du forum.',
            'moderation' => 'Topics and replies are checked by moderators. They can be approved, rejected, or deleted. This keeps the forum safe and relevant.',
            'modération' => 'Les sujets et réponses sont vérifiés par les modérateurs. Ils peuvent être approuvés, refusés ou supprimés. Cela garde le forum sûr et pertinent.',
            // Events
            'event' => 'Events are in the "Events" section of the menu. You can see upcoming events, their date and location, and register. Go to Events to browse.',
            'événement' => 'Les événements sont dans la section "Events" du menu. Vous pouvez voir les prochains événements, leur date et lieu, et vous inscrire. Allez dans Events pour parcourir.',
            'events' => 'Events are in the "Events" section of the menu. You can see upcoming events, their date and location, and register. Go to Events to browse.',
            'événements' => 'Les événements sont dans la section "Events" du menu. Vous pouvez voir les prochains événements, leur date et lieu, et vous inscrire. Allez dans Events pour parcourir.',
            'evenement' => 'Les événements sont dans la section "Events" du menu. Vous pouvez voir les prochains événements, leur date et lieu, et vous inscrire. Allez dans Events pour parcourir.',
            'where event' => 'Upcoming events are listed in the Events section (menu). Each event shows its name, date and location. You can also ask me "what events are there?" for a summary if the assistant has access to the list.',
            'où événement' => 'Les prochains événements sont listés dans la section Events (menu). Chaque événement affiche son nom, sa date et son lieu. Vous pouvez aussi demander "quels événements il y a" pour un résumé.',
            // Places / locations
            'place' => 'Event locations are shown on each event in the Events section. For recycling and waste collection points, check the relevant sections in the menu (Recycling Buyers, Waste Collection, Donations).',
            'lieu' => 'Les lieux des événements sont indiqués sur chaque événement dans la section Events. Pour les points de recyclage et collecte, consultez les sections du menu (Recycling Buyers, Waste Collection, Donations).',
            'location' => 'Event locations are shown on each event in the Events section. For recycling and waste collection, check Recycling Buyers, Waste Collection, and Donations in the menu.',
            'lieux' => 'Les lieux des événements sont indiqués sur chaque événement dans la section Events. Pour les lieux de recyclage et collecte, consultez les sections du menu.',
            'places' => 'Event locations are on each event page in Events. For recycling/donation places, see Recycling Buyers, Waste Collection, and Donations in the menu.',
            // Donations
            'donation' => 'Donations are in the "Donations" section of the menu. You can see how to donate and participate in the platform\'s donation actions.',
            'don' => 'Les dons sont dans la section "Donations" du menu. Vous pouvez voir comment donner et participer aux actions de don de la plateforme.',
            'donations' => 'Donations are in the "Donations" section of the menu. You can see how to donate and participate in the platform\'s donation actions.',
            'dons' => 'Les dons sont dans la section "Donations" du menu. Vous pouvez voir comment donner et participer aux actions de don.',
            // Recycling / waste
            'recycling' => 'Recycling-related services are in "Recycling Buyers" and "Waste Collection" in the menu. The forum also allows discussions about recycling. Events often include eco and recycling activities.',
            'recyclage' => 'Les services liés au recyclage sont dans "Recycling Buyers" et "Waste Collection" du menu. Le forum permet aussi d\'échanger sur le recyclage. Les événements incluent souvent des actions éco et recyclage.',
            'waste' => 'Waste collection and recycling are in "Waste Collection" and "Recycling Buyers" in the menu. You can also discuss these topics on the forum.',
            'déchet' => 'La collecte des déchets et le recyclage sont dans "Waste Collection" et "Recycling Buyers" du menu. Vous pouvez aussi en parler sur le forum.',
            'collecte' => 'La collecte des déchets est dans la section "Waste Collection" du menu. Consultez aussi "Recycling Buyers" et "Donations" pour les actions liées.',
            // General
            'help' => 'I can answer questions about the forum, events, places/locations, donations, recycling, and waste collection. Ask in English or French!',
            'aide' => 'Je peux répondre sur le forum, les événements, les lieux, les dons, le recyclage et la collecte. Posez votre question en français ou en anglais !',
            'hello' => 'Hello! I\'m the Bladna assistant. Ask me about the forum, events, places, donations, or recycling.',
            'bonjour' => 'Bonjour ! Je suis l\'assistant Bladna. Demandez-moi sur le forum, les événements, les lieux, les dons ou le recyclage.',
        ];
    }

    public function answer(string $question): string
    {
        $question = trim($question);
        if ($question === '') {
            return 'Please type a question. For example: "What events are there?", "Where are the events?", "How do I create a topic?", or "What are the forum rules?"';
        }

        $lower = mb_strtolower($question);

        // Liste réelle des derniers événements (depuis la BDD) : nom, date, lieu
        $listEventsResponse = $this->tryListEvents($lower);
        if ($listEventsResponse !== null) {
            return $listEventsResponse;
        }

        // Liste réelle des sujets du forum (depuis la BDD)
        $listTopicsResponse = $this->tryListRecentTopics($lower);
        if ($listTopicsResponse !== null) {
            return $listTopicsResponse;
        }

        // « Mon idée / ce sujet existe déjà ? » → sujets similaires (embeddings ou recherche par mots-clés)
        $similarTopicsResponse = $this->trySuggestSimilarTopics($lower, $question);
        if ($similarTopicsResponse !== null) {
            return $similarTopicsResponse;
        }

        // Si la question parle d’événements mais pas de liste → message générique
        if (str_contains($lower, 'evenement') || str_contains($lower, 'événement') || str_contains($lower, 'events') || str_contains($lower, 'événements')
            || (str_contains($lower, 'event') && !str_contains($lower, 'donation'))) {
            return 'Les événements sont dans la section "Events" du menu. Vous pouvez voir les prochains événements, leur date et lieu, et vous inscrire. Allez dans Events pour parcourir.';
        }

        foreach ($this->predefined as $keyword => $answer) {
            if (str_contains($lower, $keyword)) {
                return $answer;
            }
        }

        if ($this->openAiApiKey !== null && $this->openAiApiKey !== '' && $this->httpClient !== null) {
            $result = $this->askOpenAi($question);
            // Si OpenAI a renvoyé "temporarily unavailable", proposer quand même une réponse selon les mots de la question
            if (str_contains($result, 'temporarily unavailable')) {
                if (str_contains($lower, 'evenement') || str_contains($lower, 'événement') || str_contains($lower, 'event') || str_contains($lower, 'events')) {
                    return 'Les événements sont dans la section "Events" du menu. Vous pouvez voir les prochains événements, leur date et lieu. Allez dans Events pour parcourir.';
                }
                if (str_contains($lower, 'don') || str_contains($lower, 'donation') || str_contains($lower, 'dons')) {
                    return 'Les dons sont dans la section "Donations" du menu. Vous pouvez voir comment donner et participer aux actions de don.';
                }
                if (str_contains($lower, 'recyclage') || str_contains($lower, 'recycling')) {
                    return 'Le recyclage : consultez "Recycling Buyers" et "Waste Collection" dans le menu.';
                }
            }
            return $result;
        }

        return 'I understood your question. You can ask about: the forum (rules, create topic, reply), events (where, when), places/locations, donations, recycling, and waste collection. For detailed answers on events and places, configure OPENAI_API_KEY in .env so the assistant can use real data.';
    }

    /** If the user is asking for events list, return formatted list from DB or null. */
    private function tryListEvents(string $lower): ?string
    {
        if ($this->eventRepository === null) {
            return null;
        }

        $aboutEvents = str_contains($lower, 'evenement') || str_contains($lower, 'événement')
            || str_contains($lower, 'event') || str_contains($lower, 'events') || str_contains($lower, 'événements');
        $wantsList = str_contains($lower, 'liste') || str_contains($lower, 'dernier') || str_contains($lower, 'quels')
            || str_contains($lower, 'donne') || str_contains($lower, 'donn') || str_contains($lower, 'kistaer')
            || str_contains($lower, 'what') || str_contains($lower, 'which') || str_contains($lower, 'ici');

        if (!$aboutEvents || !$wantsList) {
            return null;
        }

        $events = $this->eventRepository->findRecentEvents(15);
        $isFrench = preg_match('/\b(liste|dernier|quels|donne|evenement|événement|sont|les)\b/u', $lower);

        if ($events === []) {
            return $isFrench
                ? 'Il n\'y a pas encore d\'événements en base. Consultez la section "Events" du menu pour en créer ou voir les mises à jour.'
                : 'There are no events in the database yet. Check the "Events" section in the menu for updates.';
        }

        $lines = [];
        foreach ($events as $i => $event) {
            $name = $event->getName() ?? 'Event';
            $date = $event->getEventDate() ? $event->getEventDate()->format('d/m/Y H:i') : '';
            $location = $event->getLocation() ?? '';
            $lines[] = ($i + 1) . '. ' . $name . ($date ? ' — ' . $date : '') . ($location ? ' — Lieu : ' . $location : '');
        }

        $intro = $isFrench
            ? 'Voici les derniers événements (données réelles) :'
            : 'Here are the latest events (real data):';
        $outro = $isFrench
            ? 'Allez dans la section "Events" du menu pour voir les détails et vous inscrire.'
            : 'Go to the "Events" section in the menu to see details and register.';

        return $intro . "\n\n" . implode("\n", $lines) . "\n\n" . $outro;
    }

    /** If the user is asking for forum topics list, return formatted list from DB or null. */
    private function tryListRecentTopics(string $lower): ?string
    {
        if ($this->forumTopicRepository === null) {
            return null;
        }

        $wantsList = str_contains($lower, 'nouveau') || str_contains($lower, 'new')
            || str_contains($lower, 'recent') || str_contains($lower, 'dernier')
            || str_contains($lower, 'liste') || str_contains($lower, 'quels')
            || str_contains($lower, 'quel ') || str_contains($lower, 'what are')
            || str_contains($lower, 'which topic') || str_contains($lower, 'quelles sont')
            || str_contains($lower, 'qu\'elles') || str_contains($lower, 'quels sont')
            || str_contains($lower, 'existant') || str_contains($lower, 'exist') || str_contains($lower, 'qui existent');

        $aboutTopics = str_contains($lower, 'topic') || str_contains($lower, 'sujet')
            || str_contains($lower, 'sujets') || str_contains($lower, 'topics')
            || str_contains($lower, 'discussion') || str_contains($lower, 'discussions')
            || (str_contains($lower, 'forum') && $wantsList);

        if (!$wantsList || !$aboutTopics) {
            return null;
        }

        $topics = $this->forumTopicRepository->findApprovedTopics();
        $topics = array_slice($topics, 0, 10);
        $isFrench = preg_match('/\b(nouveau|x|les|quels|quelles|liste|dernier|sujets?)\b/u', $lower);

        if ($topics === []) {
            return $isFrench
                ? 'Il n\'y a pas encore de sujets approuvés sur le forum. Soyez le premier à en créer un avec "New topic" !'
                : 'There are no approved topics on the forum yet. Be the first to create one with "New topic"!';
        }

        $lines = [];
        foreach ($topics as $i => $topic) {
            $title = $topic->getTitle() ?? 'Topic';
            $date = $topic->getCreatedAt() ? $topic->getCreatedAt()->format('d/m/Y') : '';
            $cat = $topic->getCategory()?->getName() ?? '';
            $lines[] = ($i + 1) . '. ' . $title . ($date ? ' (' . $date . ')' : '') . ($cat ? ' — ' . $cat : '');
        }

        $intro = $isFrench
            ? 'Voici les derniers sujets du forum (les plus récents en premier). Cliquez sur "Forum" dans le menu pour les ouvrir et répondre :'
            : 'Here are the latest topics on the forum (newest first). Click "Forum" in the menu to open them and reply:';
        $outro = $isFrench
            ? 'Allez sur la page Forum pour voir tous les sujets et participer.'
            : 'Go to the Forum page to see all topics and join the discussion.';

        return $intro . "\n\n" . implode("\n", $lines) . "\n\n" . $outro;
    }

    /**
     * « Mon idée / ce sujet existe déjà ? » : cherche des sujets similaires (embeddings ou mots-clés)
     * et répond "Oui, des sujets proches : …" ou "Aucun sujet similaire, vous pouvez créer le vôtre".
     */
    private function trySuggestSimilarTopics(string $lower, string $question): ?string
    {
        if ($this->forumTopicRepository === null) {
            return null;
        }

        $isIdeaCheck = str_contains($lower, 'idée') || str_contains($lower, 'idee')
            || str_contains($lower, 'existe déjà') || str_contains($lower, 'existe deja')
            || str_contains($lower, 'déjà exist') || str_contains($lower, 'deja exist')
            || str_contains($lower, 'sujet similaire') || str_contains($lower, 'similar topic')
            || str_contains($lower, 'déjà parlé') || str_contains($lower, 'deja parle')
            || str_contains($lower, 'already exist') || str_contains($lower, 'any topic about')
            || str_contains($lower, 'quelqu\'un a déjà') || str_contains($lower, 'quelquun a deja')
            || str_contains($lower, 'sujet sur ') || str_contains($lower, 'topic about')
            || (preg_match('/\b(avoir|créer)\s+un\s+sujet\s+sur\b/u', $lower))
            || (preg_match('/\by a[- ]t[- ]il\s+(un\s+)?sujet\b/u', $lower));

        if (!$isIdeaCheck) {
            return null;
        }

        $topics = [];
        $minScore = 0.35;

        if ($this->embeddingService !== null && $this->embeddingService->isAvailable()) {
            $scored = $this->embeddingService->findSimilarTopics($question, 8);
            foreach ($scored as $item) {
                $score = $item['score'] ?? 0;
                if ($score >= $minScore && isset($item['topic'])) {
                    $topics[] = $item['topic'];
                }
            }
        }

        if ($topics === []) {
            $searchText = $question;
            $topics = $this->forumTopicRepository->findApprovedTopicsContaining($searchText, 8);
        }

        $isFrench = preg_match('/\b(idée|existe|sujet|déjà|parlé|forum)\b/u', $lower);

        if ($topics === []) {
            return $isFrench
                ? 'Aucun sujet similaire trouvé pour l\'instant. Vous pouvez créer le vôtre avec "New topic" sur la page Forum.'
                : 'No similar topic found yet. You can create yours with "New topic" on the Forum page.';
        }

        $lines = [];
        foreach (array_slice($topics, 0, 5) as $i => $topic) {
            $title = $topic->getTitle() ?? 'Topic';
            $cat = $topic->getCategory()?->getName() ?? '';
            $lines[] = ($i + 1) . '. ' . $title . ($cat ? ' — ' . $cat : '');
        }

        $intro = $isFrench
            ? 'Oui, des sujets proches existent déjà. Vous pouvez les consulter sur la page Forum :'
            : 'Yes, similar topics already exist. You can view them on the Forum page:';
        $outro = $isFrench
            ? 'Vous pouvez participer à ces discussions ou créer un nouveau sujet avec "New topic" si le vôtre est différent.'
            : 'You can join these discussions or create a new topic with "New topic" if yours is different.';

        return $intro . "\n\n" . implode("\n", $lines) . "\n\n" . $outro;
    }

    private function askOpenAi(string $question): string
    {
        $eventsContext = $this->buildEventsContext();
        $forumContext = $this->buildForumContext($question);
        $systemPrompt = $this->buildSystemPrompt($eventsContext, $forumContext);

        try {
            $response = $this->httpClient->request('POST', 'https://api.openai.com/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->openAiApiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => mb_substr($question, 0, 500)],
                    ],
                    'max_tokens' => 250,
                    'temperature' => 0.7,
                ],
                'timeout' => 10,
            ]);
            $data = $response->toArray();
            $content = $data['choices'][0]['message']['content'] ?? '';
            return trim($content) !== '' ? trim($content) : 'I couldn\'t generate an answer. Please try again or ask something else.';
        } catch (\Throwable $e) {
            return 'The assistant is temporarily unavailable. You can ask about: forum, events (see Events in the menu), places, donations, or recycling.';
        }
    }

    /**
     * RAG: build context from forum topics relevant to the question (used by answer() to replace "temporarily unavailable" when possible).
     */
    public static function getUnavailableFallbackMessage(): string
    {
        return 'L’assistant est temporairement indisponible. Vous pouvez consulter : Forum, Events (menu), Donations, Recycling Buyers, Waste Collection. Réessayez plus tard.';
    }

    /**
     * RAG: build context from forum topics relevant to the question.
     * Uses semantic search (embeddings) if available, else recent approved topics.
     */
    private function buildForumContext(string $question): string
    {
        if ($this->forumTopicRepository === null) {
            return '';
        }

        $topics = [];
        if ($this->embeddingService !== null && $this->embeddingService->isAvailable()) {
            $scored = $this->embeddingService->findSimilarTopics($question, 10);
            foreach ($scored as $item) {
                $topics[] = $item['topic'];
            }
        }
        if ($topics === []) {
            $all = $this->forumTopicRepository->findApprovedTopics();
            $topics = array_slice($all, 0, 10);
        }

        if ($topics === []) {
            return '';
        }

        $lines = [];
        foreach ($topics as $i => $topic) {
            $title = $topic->getTitle() ?? 'Topic';
            $content = $topic->getContent() ? mb_substr($topic->getContent(), 0, 200) . (mb_strlen($topic->getContent()) > 200 ? '...' : '') : '';
            $cat = $topic->getCategory()?->getName() ?? '';
            $lines[] = ($i + 1) . ". [{$title}] ({$cat})\n   " . str_replace("\n", ' ', $content);
        }
        return "Relevant forum topics (use these to answer; cite topic titles when useful):\n\n" . implode("\n\n", $lines);
    }

    private function buildEventsContext(): string
    {
        if ($this->eventRepository === null) {
            return 'No event data available.';
        }
        $events = $this->eventRepository->findUpcomingEvents();
        if ($events === []) {
            return 'There are no upcoming events in the database right now. Tell the user to check the Events section of the site for updates.';
        }
        $lines = [];
        foreach (array_slice($events, 0, 15) as $event) {
            $name = $event->getName() ?? 'Event';
            $date = $event->getEventDate() ? $event->getEventDate()->format('d/m/Y H:i') : '?';
            $location = $event->getLocation() ?? '?';
            $lines[] = "- {$name} | Date: {$date} | Location: {$location}";
        }
        return "Upcoming events (name | date | location):\n" . implode("\n", $lines) . "\n\nTell the user they can see and register for these in the Events section of the menu.";
    }

    private function buildSystemPrompt(string $eventsContext, string $forumContext = ''): string
    {
        $forumBlock = $forumContext !== '' ? "\n\n{$forumContext}" : '';

        return <<<PROMPT
You are the Bladna platform assistant. Bladna is an eco/recycling platform with: Forum (discussions), Events (with date and location), Donations, Recycling Buyers, Waste Collection.

You can answer questions about:
- Forum: rules, how to create a topic, how to reply, categories. When the user asks about existing discussions or what people said, use the forum topics listed below and cite them by title when relevant (e.g. "In the topic '...' we discuss...").
- Events: what events exist, where they are, when they are. Use the list below for real data.
- Places / locations: event locations are in the events list; for recycling/donation places, direct users to the menu sections.
- Donations, recycling, waste collection: direct users to the relevant menu sections (Donations, Recycling Buyers, Waste Collection).

Answer briefly (1-4 sentences). Be helpful and friendly. Use the same language as the user (French or English). When your answer is based on forum topics, mention them by title so the user can find them on the Forum page.

Current data - {$eventsContext}{$forumBlock}
PROMPT;
    }
}
