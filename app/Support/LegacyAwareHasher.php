<?php

namespace App\Support;

use Illuminate\Hashing\BcryptHasher;

/**
 * Bcrypt hasher that also accepts Gnuboard5 PBKDF2 hashes ("sha256:12000:<salt>:<hash>").
 *
 * Legacy hashes report needsRehash() = true, so Laravel's auth guard
 * re-hashes the password with bcrypt on the user's first successful login.
 */
class LegacyAwareHasher extends BcryptHasher
{
    public function check(#[\SensitiveParameter] $value, $hashedValue, array $options = []): bool
    {
        if (self::isLegacy($hashedValue)) {
            return self::checkLegacy($value, $hashedValue);
        }

        return parent::check($value, $hashedValue, $options);
    }

    public function needsRehash($hashedValue, array $options = []): bool
    {
        return self::isLegacy($hashedValue) || parent::needsRehash($hashedValue, $options);
    }

    public function info($hashedValue): array
    {
        if (self::isLegacy($hashedValue)) {
            return ['algo' => 'pbkdf2-legacy', 'algoName' => 'pbkdf2', 'options' => []];
        }

        return parent::info($hashedValue);
    }

    public static function isLegacy(?string $hash): bool
    {
        return is_string($hash) && preg_match('/^sha(1|256|512):\d+:[^:]+:[^:]+$/', $hash) === 1;
    }

    public static function checkLegacy(string $password, string $hash): bool
    {
        [$algo, $iterations, $salt, $encoded] = explode(':', $hash, 4);
        $expected = base64_decode($encoded, true);

        if ($expected === false || $expected === '') {
            return false;
        }

        // Gnuboard passes the base64 salt string itself (not decoded) to PBKDF2.
        $actual = hash_pbkdf2($algo, $password, $salt, (int) $iterations, strlen($expected), true);

        return hash_equals($expected, $actual);
    }
}
