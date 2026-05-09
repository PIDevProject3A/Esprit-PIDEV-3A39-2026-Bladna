<?php

namespace App\Service;

class BadWordDetector
{
    /**
     * Liste des mauvais mots/termes inappropriés
     */
    private array $badWords = [
        // Insultes et termes offensants (français/anglais)
        'connard', 'con', 'débile', 'idiot', 'imbécile', 'salaud',
        'bastard', 'damn', 'shit', 'ass', 'asshole', 'bitch', 'fucking',
        'fuck', 'crap', 'piss', 'dick', 'cock', 'pussy', 'twat',
        'wanker', 'git', 'bugger',
        
        // Termes discriminatoires
        'raciste', 'antisémite', 'homophobe',
        'nigger', 'faggot', 'retard', 'retarded',
        
        // Termes sexuels inappropriés
        'porno', 'porn', 'xxx', 'sex tape', 'nude',
        
        // Spam/Phishing
        'cialis', 'viagra', 'casino', 'lottery', 'bitcoin',
        'click here', 'buy now', 'limited offer',
    ];

    /**
     * Détecte les mauvais mots dans un texte
     * 
     * @param string $text Le texte à analyser
     * @return array Les mauvais mots trouvés ou tableau vide
     */
    public function detect(string $text): array
    {
        $foundWords = [];
        $textLower = mb_strtolower($text, 'UTF-8');
        
        foreach ($this->badWords as $badWord) {
            // Utilise une limite de mot pour éviter les faux positifs
            if (preg_match('/\b' . preg_quote($badWord, '/') . '\b/i', $textLower)) {
                $foundWords[] = $badWord;
            }
        }
        
        return array_unique($foundWords);
    }

    /**
     * Vérifie si le texte contient des mauvais mots
     * 
     * @param string $text Le texte à analyser
     * @return bool True si des mauvais mots sont trouvés
     */
    public function hasBadWords(string $text): bool
    {
        return count($this->detect($text)) > 0;
    }

    /**
     * Filtrer et remplacer les mauvais mots
     * 
     * @param string $text Le texte à filtrer
     * @param string $replacement Le caractère de remplacement (par défaut *)
     * @return string Le texte filtré
     */
    public function filterBadWords(string $text, string $replacement = '*'): string
    {
        $filtered = $text;
        $textLower = mb_strtolower($text, 'UTF-8');
        
        foreach ($this->badWords as $badWord) {
            // Remplacer le mauvais mot par des astérisques
            $mask = str_repeat($replacement, mb_strlen($badWord, 'UTF-8'));
            $filtered = preg_replace('/\b' . preg_quote($badWord, '/') . '\b/i', $mask, $filtered);
        }
        
        return $filtered;
    }

    /**
     * Ajouter un mauvais mot à la liste
     * 
     * @param string $word Le mot à ajouter
     */
    public function addBadWord(string $word): void
    {
        $word = mb_strtolower($word, 'UTF-8');
        if (!in_array($word, $this->badWords)) {
            $this->badWords[] = $word;
        }
    }

    /**
     * Obtenir tous les mauvais mots
     * 
     * @return array La liste des mauvais mots
     */
    public function getBadWords(): array
    {
        return $this->badWords;
    }
}
