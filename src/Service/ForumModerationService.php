<?php

namespace App\Service;

use App\Entity\ForumTopic;
use App\Entity\ForumResponse;
use App\Entity\User;

/**
 * Service de modération pour les topics et réponses du forum
 * Détecte et gère les contenus inappropriés
 */
class ForumModerationService
{
    public function __construct(
        private BadWordDetector $badWordDetector,
    ) {
    }

    /**
     * Vérifie un topic et retourne les mauvais mots trouvés
     * 
     * @param ForumTopic $topic
     * @return array
     */
    public function validateForumTopic(ForumTopic $topic): array
    {
        $violations = [];

        // Vérifier le titre
        $titleBadWords = $this->badWordDetector->detect($topic->getTitle() ?? '');
        if (!empty($titleBadWords)) {
            $violations['title'] = $titleBadWords;
        }

        // Vérifier le contenu
        $contentBadWords = $this->badWordDetector->detect($topic->getContent() ?? '');
        if (!empty($contentBadWords)) {
            $violations['content'] = $contentBadWords;
        }

        return $violations;
    }

    /**
     * Vérifie une réponse et retourne les mauvais mots trouvés
     * 
     * @param ForumResponse $response
     * @return array
     */
    public function validateForumResponse(ForumResponse $response): array
    {
        $violations = [];

        // Vérifier le contenu
        $contentBadWords = $this->badWordDetector->detect($response->getContent() ?? '');
        if (!empty($contentBadWords)) {
            $violations['content'] = $contentBadWords;
        }

        return $violations;
    }

    /**
     * Filtre automatiquement les mauvais mots dans le contenu
     * Utile comme deuxième couche de protection
     * 
     * @param string $text
     * @param string $replacement
     * @return string
     */
    public function filterContent(string $text, string $replacement = '***'): string
    {
        return $this->badWordDetector->filterBadWords($text, $replacement);
    }

    /**
     * Vérifie si un contenu est "sûr" (pas de mauvais mots)
     * 
     * @param string $content
     * @return bool
     */
    public function isContentSafe(string $content): bool
    {
        return !$this->badWordDetector->hasBadWords($content);
    }

    /**
     * Obtient tous les mauvais mots détectés dans un texte avec leur position
     * Utile à des fins de rapport/audit
     * 
     * @param string $text
     * @return array Tableau associatif avec les mots et leurs positions
     */
    public function getDetailedViolations(string $text): array
    {
        $violations = [];
        $textLower = mb_strtolower($text, 'UTF-8');
        
        foreach ($this->badWordDetector->getBadWords() as $badWord) {
            if (preg_match_all('/\b' . preg_quote($badWord, '/') . '\b/i', $textLower, $matches, PREG_OFFSET_CAPTURE)) {
                foreach ($matches[0] as $match) {
                    $violations[] = [
                        'word' => $badWord,
                        'position' => $match[1],
                        'context' => $this->getContext($text, $match[1], 50),
                    ];
                }
            }
        }
        
        return $violations;
    }

    /**
     * Obtient le contexte autour d'une violation
     * 
     * @param string $text
     * @param int $position
     * @param int $length
     * @return string
     */
    private function getContext(string $text, int $position, int $length = 50): string
    {
        $start = max(0, $position - $length);
        $end = min(mb_strlen($text, 'UTF-8'), $position + $length);
        
        return mb_substr($text, $start, $end - $start, 'UTF-8');
    }

    /**
     * Ajouter un nouveau mot à la blacklist de modération
     * 
     * @param string $word
     */
    public function addBadWord(string $word): void
    {
        $this->badWordDetector->addBadWord($word);
    }
}
