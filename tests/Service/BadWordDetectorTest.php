<?php

namespace App\Tests\Service;

use App\Service\BadWordDetector;
use PHPUnit\Framework\TestCase;

class BadWordDetectorTest extends TestCase
{
    private BadWordDetector $detector;

    protected function setUp(): void
    {
        $this->detector = new BadWordDetector();
    }

    /**
     * Test: Détecte un mauvais mot simple
     */
    public function testDetectSingleBadWord(): void
    {
        $text = "This is a shit message";
        $badWords = $this->detector->detect($text);
        
        $this->assertNotEmpty($badWords);
        $this->assertContains('shit', $badWords);
    }

    /**
     * Test: Détecte plusieurs mauvais mots
     */
    public function testDetectMultipleBadWords(): void
    {
        $text = "This damn shit is fucking annoying";
        $badWords = $this->detector->detect($text);
        
        $this->assertCount(3, $badWords);
        $this->assertContains('damn', $badWords);
        $this->assertContains('shit', $badWords);
        $this->assertContains('fucking', $badWords);
    }

    /**
     * Test: Ne détecte pas de mauvais mots si le texte est propre
     */
    public function testNoDetectionInCleanText(): void
    {
        $text = "This is a nice and clean message";
        $badWords = $this->detector->detect($text);
        
        $this->assertEmpty($badWords);
    }

    /**
     * Test: Détecte les mauvais mots insensibles à la casse
     */
    public function testDetectCaseInsensitive(): void
    {
        $text = "This is SHIT and FUCK";
        $badWords = $this->detector->detect($text);
        
        $this->assertContains('shit', $badWords);
        $this->assertContains('fuck', $badWords);
    }

    /**
     * Test: Vérifie si le texte contient des mauvais mots
     */
    public function testHasBadWords(): void
    {
        $text = "This message contains a bad word";
        $this->assertFalse($this->detector->hasBadWords($text));

        $text = "This message contains shit";
        $this->assertTrue($this->detector->hasBadWords($text));
    }

    /**
     * Test: Filtre les mauvais mots avec astérisques
     */
    public function testFilterBadWordsDefault(): void
    {
        $text = "This is shit and fuck";
        $filtered = $this->detector->filterBadWords($text);
        
        $this->assertStringContainsString('****', $filtered); // shit = 4 caractères
        $this->assertStringNotContainsString('shit', $filtered);
        $this->assertStringNotContainsString('fuck', $filtered);
    }

    /**
     * Test: Filtre les mauvais mots avec un caractère personnalisé
     */
    public function testFilterBadWordsCustomReplacement(): void
    {
        $text = "This is shit";
        $filtered = $this->detector->filterBadWords($text, '#');
        
        $this->assertStringContainsString('####', $filtered);
        $this->assertStringNotContainsString('shit', $filtered);
    }

    /**
     * Test: Ajoute un nouveau mauvais mot
     */
    public function testAddBadWord(): void
    {
        $text = "This contains testword";
        
        // Avant d'ajouter le mot
        $this->assertEmpty($this->detector->detect($text));
        
        // Ajouter le mot
        $this->detector->addBadWord('testword');
        
        // Après l'ajout
        $badWords = $this->detector->detect($text);
        $this->assertContains('testword', $badWords);
    }

    /**
     * Test: Évite les faux positifs (pas de détection dans les mots composés)
     */
    public function testNoBadwordInsideWord(): void
    {
        // Le mot "ass" est un mauvais mot mais "class" ne doit pas être détecté
        $text = "This class is great";
        $badWords = $this->detector->detect($text);
        
        $this->assertEmpty($badWords);
    }

    /**
     * Test: Obtient tous les mauvais mots
     */
    public function testGetAllBadWords(): void
    {
        $allWords = $this->detector->getBadWords();
        
        $this->assertNotEmpty($allWords);
        $this->assertIsArray($allWords);
        $this->assertTrue(count($allWords) > 5);
    }

    /**
     * Test: Détecte rapidement sans mauvais mots
     */
    public function testPerformanceCleanText(): void
    {
        $text = "This is a very long clean message with many words " . str_repeat("word ", 100);
        
        $start = microtime(true);
        $badWords = $this->detector->detect($text);
        $duration = microtime(true) - $start;
        
        $this->assertEmpty($badWords);
        $this->assertLessThan(0.1, $duration); // Moins de 100ms
    }
}
