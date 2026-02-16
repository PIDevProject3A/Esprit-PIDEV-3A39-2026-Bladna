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

        // Questions sur les nouveaux / derniers sujets → liste réelle depuis la BDD
        $listTopicsResponse = $this->tryListRecentTopics($lower);
        if ($listTopicsResponse !== null) {
            return $listTopicsResponse;
        }

        foreach ($this->predefined as $keyword => $answer) {
            if (str_contains($lower, $keyword)) {
                return $answer;
            }
        }

        if ($this->openAiApiKey !== null && $this->openAiApiKey !== '' && $this->httpClient !== null) {
            return $this->askOpenAi($question);
        }

        return 'I understood your question. You can ask about: the forum (rules, create topic, reply), events (where, when), places/locations, donations, recycling, and waste collection. For detailed answers on events and places, configure OPENAI_API_KEY in .env so the assistant can use real data.';
    }

    /**
     * Answer a question about a place from an uploaded image (e.g. "Can I do an event here?", "How to clean this place?").
     * Requires OPENAI_API_KEY and uses Vision API (gpt-4o-mini).
     */
    public function answerWithImage(string $question, string $imageBase64, string $mimeType = 'image/jpeg'): string
    {
        if ($this->openAiApiKey === null || $this->openAiApiKey === '' || $this->httpClient === null) {
            return 'Image analysis is not available (OpenAI API key not configured). You can still ask text questions about the forum, events, or places.';
        }

        $text = trim($question) !== ''
            ? $question
            : 'Look at this place. Can we organize an event here? How could we clean or improve this place? Answer in a short, practical way. / Regarde ce lieu. Peut-on y organiser un événement ? Comment nettoyer ou améliorer cet endroit ? Réponds de façon courte et pratique.';

        $content = [
            ['type' => 'text', 'text' => mb_substr($text, 0, 500)],
            ['type' => 'image_url', 'image_url' => ['url' => 'data:' . $mimeType . ';base64,' . $imageBase64]],
        ];

        $systemPrompt = <<<PROMPT
You are the Bladna platform assistant. The user is sending you a photo of a place (park, street, square, etc.).
Answer their question about:
- Whether they can organize an event there (practical advice: space, safety, access).
- How to clean or improve the place (eco-friendly tips: waste, recycling, green actions).
Be brief (2-5 sentences), practical and friendly. Use the same language as the user (French or English).
PROMPT;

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
                        ['role' => 'user', 'content' => $content],
                    ],
                    'max_tokens' => 300,
                    'temperature' => 0.6,
                ],
                'timeout' => 15,
            ]);
            $data = $response->toArray();
            $messageContent = $data['choices'][0]['message']['content'] ?? '';
            return trim($messageContent) !== '' ? trim($messageContent) : 'I couldn\'t analyze the image. Please try again with another photo or rephrase your question.';
        } catch (\Throwable $e) {
            return 'Image analysis is temporarily unavailable. Try again later or ask your question in text only.';
        }
    }

    /** If the user is asking for new/recent topics list, return formatted response or null. */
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
            || str_contains($lower, 'qu\'elles') || str_contains($lower, 'quels sont');

        $aboutTopics = str_contains($lower, 'topic') || str_contains($lower, 'sujet')
            || str_contains($lower, 'sujets') || str_contains($lower, 'topics')
            || str_contains($lower, 'discussion') || str_contains($lower, 'discussions');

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

    private function askOpenAi(string $question): string
    {
        $context = $this->buildEventsContext();
        $systemPrompt = $this->buildSystemPrompt($context);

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

    private function buildSystemPrompt(string $eventsContext): string
    {
        return <<<PROMPT
You are the Bladna platform assistant. Bladna is an eco/recycling platform with: Forum (discussions), Events (with date and location), Donations, Recycling Buyers, Waste Collection.

You can answer questions about:
- Forum: rules, how to create a topic, how to reply, categories.
- Events: what events exist, where they are, when they are. Use the list below for real data.
- Places / locations: event locations are in the events list; for recycling/donation places, direct users to the menu sections.
- Donations, recycling, waste collection: direct users to the relevant menu sections (Donations, Recycling Buyers, Waste Collection).

Answer briefly (1-4 sentences). Be helpful and friendly. Use the same language as the user (French or English). If you don't know, say so and suggest where to look on the site.

Current data - {$eventsContext}
PROMPT;
    }
}
