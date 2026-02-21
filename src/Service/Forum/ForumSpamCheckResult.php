<?php

namespace App\Service\Forum;

/**
 * Result of spam/abuse check for forum content.
 */
final class ForumSpamCheckResult
{
    public function __construct(
        private readonly bool $isSpam,
        private readonly array $reasons = [],
    ) {
    }

    public function isSpam(): bool
    {
        return $this->isSpam;
    }

    /** @return string[] */
    public function getReasons(): array
    {
        return $this->reasons;
    }

    public static function ok(): self
    {
        return new self(false, []);
    }

    public static function spam(array $reasons): self
    {
        return new self(true, $reasons);
    }
}
