<?php

namespace App\Service\Forum;

use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Advanced spam & abuse detection for forum content.
 * - Rule-based checks (links, repeated chars, forbidden words, caps).
 * - Optional AI moderation via OpenAI Moderation API when OPENAI_API_KEY is set.
 */
final class ForumSpamChecker
{
    private const MAX_LINKS = 3;
    private const MAX_REPEATED_CHAR = 5;
    private const MAX_CAPS_RATIO = 0.8;
    private const MIN_CONTENT_LENGTH_FOR_RULES = 5;

    /** @var string[] */
    private array $forbiddenWords = [];

    private ?string $openAiApiKey;

    public function __construct(
        private readonly ?HttpClientInterface $httpClient = null,
        #[\SensitiveParameter] ?string $openAiApiKey = null,
        ?array $forbiddenWords = null,
    ) {
        $this->openAiApiKey = $openAiApiKey;
        if ($forbiddenWords !== null) {
            $this->forbiddenWords = array_map('strtolower', $forbiddenWords);
        }
    }

    public function checkTopic(string $title, string $content): ForumSpamCheckResult
    {
        $combined = $title . "\n" . $content;
        $reasons = $this->runRules($combined);
        if ($reasons !== []) {
            return ForumSpamCheckResult::spam($reasons);
        }
        if ($this->openAiApiKey !== null && $this->openAiApiKey !== '') {
            $aiReasons = $this->checkWithOpenAIModeration($combined);
            if ($aiReasons !== []) {
                return ForumSpamCheckResult::spam($aiReasons);
            }
        }
        return ForumSpamCheckResult::ok();
    }

    public function checkResponse(string $content): ForumSpamCheckResult
    {
        $reasons = $this->runRules($content);
        if ($reasons !== []) {
            return ForumSpamCheckResult::spam($reasons);
        }
        if ($this->openAiApiKey !== null && $this->openAiApiKey !== '') {
            $aiReasons = $this->checkWithOpenAIModeration($content);
            if ($aiReasons !== []) {
                return ForumSpamCheckResult::spam($aiReasons);
            }
        }
        return ForumSpamCheckResult::ok();
    }

    /** @return string[] */
    private function runRules(string $text): array
    {
        $reasons = [];
        $text = trim($text);
        $len = mb_strlen($text);

        if ($len < self::MIN_CONTENT_LENGTH_FOR_RULES) {
            return [];
        }

        // Too many URLs
        $linkCount = preg_match_all('#https?://\S+#u', $text) ?: 0;
        if ($linkCount > self::MAX_LINKS) {
            $reasons[] = 'Too many links in your message (max ' . self::MAX_LINKS . ').';
        }

        // Repeated character (e.g. "aaaaaaa", "!!!!!!!")
        if (preg_match('/(.)\1{' . (self::MAX_REPEATED_CHAR - 1) . ',}/u', $text)) {
            $reasons[] = 'Please avoid repeating the same character many times.';
        }

        // Forbidden words
        $lower = mb_strtolower($text);
        foreach ($this->forbiddenWords as $word) {
            if ($word !== '' && str_contains($lower, $word)) {
                $reasons[] = 'Your message contains inappropriate language.';
                break;
            }
        }

        // Mostly uppercase
        $letters = preg_replace('/[^a-zA-Z]/', '', $text);
        if ($letters !== '' && $letters !== null) {
            $uppercase = preg_replace('/[^A-Z]/', '', $letters);
            if (strlen($uppercase) / strlen($letters) >= self::MAX_CAPS_RATIO) {
                $reasons[] = 'Please avoid writing mostly in capital letters.';
            }
        }

        return $reasons;
    }

    /** @return string[] */
    private function checkWithOpenAIModeration(string $input): array
    {
        if ($this->httpClient === null || $this->openAiApiKey === null || $this->openAiApiKey === '') {
            return [];
        }
        try {
            $response = $this->httpClient->request('POST', 'https://api.openai.com/v1/moderations', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->openAiApiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => ['input' => mb_substr($input, 0, 10000)],
                'timeout' => 5,
            ]);
            $data = $response->toArray();
            $result = $data['results'][0] ?? null;
            if ($result === null) {
                return [];
            }
            if (($result['flagged'] ?? false) === true) {
                $categories = $result['categories'] ?? [];
                $reasons = [];
                if (!empty($categories['harassment'])) {
                    $reasons[] = 'Content was flagged as inappropriate (harassment).';
                }
                if (!empty($categories['hate'])) {
                    $reasons[] = 'Content was flagged as hateful.';
                }
                if (!empty($categories['self-harm'])) {
                    $reasons[] = 'Content was flagged for safety.';
                }
                if (!empty($categories['sexual'])) {
                    $reasons[] = 'Content was flagged as inappropriate.';
                }
                if (!empty($categories['violence'])) {
                    $reasons[] = 'Content was flagged for violence.';
                }
                if ($reasons === []) {
                    $reasons[] = 'Your message was flagged by our content filter. Please rephrase.';
                }
                return $reasons;
            }
        } catch (\Throwable) {
            // On API error, do not block the user
            return [];
        }
        return [];
    }
}
