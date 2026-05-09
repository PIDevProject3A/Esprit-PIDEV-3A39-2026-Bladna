<?php

namespace App\Tests\Service;

use App\Entity\ForumResponse;
use App\Entity\ForumTopic;
use App\Entity\User;
use App\Service\BadWordDetector;
use App\Service\ForumModerationService;
use PHPUnit\Framework\TestCase;

class ForumModerationServiceTest extends TestCase
{
    private ForumModerationService $moderationService;
    private BadWordDetector $badWordDetector;

    protected function setUp(): void
    {
        $this->badWordDetector = new BadWordDetector();
        $this->moderationService = new ForumModerationService($this->badWordDetector);
    }

    /**
     * Test: Valide un topic sain
     */
    public function testValidateCleanForumTopic(): void
    {
        $topic = new ForumTopic();
        $topic->setTitle('Great discussion');
        $topic->setContent('This is a wonderful topic to discuss');

        $violations = $this->moderationService->validateForumTopic($topic);

        $this->assertEmpty($violations);
    }

    /**
     * Test: Détecte un topic avec mauvais mots dans le titre
     */
    public function testDetectBadWordsInTopicTitle(): void
    {
        $topic = new ForumTopic();
        $topic->setTitle('This is shit and fuck');
        $topic->setContent('This is a nice content');

        $violations = $this->moderationService->validateForumTopic($topic);

        $this->assertNotEmpty($violations);
        $this->assertArrayHasKey('title', $violations);
        $this->assertContains('shit', $violations['title']);
        $this->assertContains('fuck', $violations['title']);
    }

    /**
     * Test: Détecte un topic avec mauvais mots dans le contenu
     */
    public function testDetectBadWordsInTopicContent(): void
    {
        $topic = new ForumTopic();
        $topic->setTitle('Nice Title');
        $topic->setContent('This content contains shit and damn');

        $violations = $this->moderationService->validateForumTopic($topic);

        $this->assertNotEmpty($violations);
        $this->assertArrayHasKey('content', $violations);
        $this->assertContains('shit', $violations['content']);
        $this->assertContains('damn', $violations['content']);
    }

    /**
     * Test: Valide une réponse saine
     */
    public function testValidateCleanForumResponse(): void
    {
        $response = new ForumResponse();
        $response->setContent('This is a clean and helpful response');

        $violations = $this->moderationService->validateForumResponse($response);

        $this->assertEmpty($violations);
    }

    /**
     * Test: Détecte une réponse avec mauvais mots
     */
    public function testDetectBadWordsInResponse(): void
    {
        $response = new ForumResponse();
        $response->setContent('Your opinion is shit and fuck');

        $violations = $this->moderationService->validateForumResponse($response);

        $this->assertNotEmpty($violations);
        $this->assertArrayHasKey('content', $violations);
        $this->assertContains('shit', $violations['content']);
    }

    /**
     * Test: Filtre le contenu avec remplacement automatique
     */
    public function testFilterContent(): void
    {
        $text = "This message contains shit and fuck";
        $filtered = $this->moderationService->filterContent($text);

        $this->assertStringNotContainsString('shit', $filtered);
        $this->assertStringNotContainsString('fuck', $filtered);
        $this->assertStringContainsString('***', $filtered);
    }

    /**
     * Test: Vérifie si le contenu est sûr
     */
    public function testIsContentSafe(): void
    {
        $this->assertTrue($this->moderationService->isContentSafe('This is safe'));
        $this->assertFalse($this->moderationService->isContentSafe('This is shit'));
    }

    /**
     * Test: Obtient les violations détaillées avec contexte
     */
    public function testGetDetailedViolations(): void
    {
        $text = "This damn message contains shit and fuck";
        $violations = $this->moderationService->getDetailedViolations($text);

        $this->assertNotEmpty($violations);
        $this->assertGreaterThan(0, count($violations));
        
        // Chaque violation doit avoir word, position et context
        foreach ($violations as $violation) {
            $this->assertArrayHasKey('word', $violation);
            $this->assertArrayHasKey('position', $violation);
            $this->assertArrayHasKey('context', $violation);
        }
    }

    /**
     * Test: Ajoute un mot à la liste noire dynamiquement
     */
    public function testAddBadWordDynamically(): void
    {
        $text = "This contains testword";
        
        // Avant
        $this->assertTrue($this->moderationService->isContentSafe($text));
        
        // Ajouter le mot
        $this->moderationService->addBadWord('testword');
        
        // Après
        $this->assertFalse($this->moderationService->isContentSafe($text));
    }

    /**
     * Test: Vérifie que les mauvais mots ne sont détectés qu'avec des limites de mot
     */
    public function testBadWordBoundaries(): void
    {
        // "ass" est un mauvais mot mais ne doit pas être détecté dans "class" ou "pass"
        $safeText = "This class has passed successfully";
        
        $this->assertTrue($this->moderationService->isContentSafe($safeText));
    }

    /**
     * Test: Topic avec mauvais mots dans titre ET contenu
     */
    public function testTopicWithBadWordsInBothFields(): void
    {
        $topic = new ForumTopic();
        $topic->setTitle('This is shit');
        $topic->setContent('And this is fucking wrong');

        $violations = $this->moderationService->validateForumTopic($topic);

        $this->assertCount(2, $violations); // Titre et contenu
        $this->assertArrayHasKey('title', $violations);
        $this->assertArrayHasKey('content', $violations);
    }
}
