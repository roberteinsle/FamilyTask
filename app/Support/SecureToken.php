<?php

namespace App\Support;

/**
 * Tokens for magic links and invitations: 32 random bytes as 64 hex chars.
 * Only the SHA-256 hash is ever stored; lookups go through the hash.
 */
final class SecureToken
{
    /** Route constraint: exactly 64 lowercase hex characters. */
    public const PATTERN = '[a-f0-9]{64}';

    /**
     * @return array{0: string, 1: string} [plain token, hash]
     */
    public static function generate(): array
    {
        $token = bin2hex(random_bytes(32));

        return [$token, self::hash($token)];
    }

    public static function hash(string $token): string
    {
        return hash('sha256', $token);
    }

    public static function isWellFormed(string $token): bool
    {
        return preg_match('/\A'.self::PATTERN.'\z/', $token) === 1;
    }
}
