<?php

namespace Tests\Unit;

use App\Support\LegacyAwareHasher;
use PHPUnit\Framework\TestCase;

class LegacyAwareHasherTest extends TestCase
{
    /** Builds a hash exactly like Gnuboard5's create_hash(). */
    private function gnuboardHash(string $password): string
    {
        $salt = base64_encode(random_bytes(24));
        $hash = base64_encode(hash_pbkdf2('sha256', $password, $salt, 12000, 24, true));

        return "sha256:12000:$salt:$hash";
    }

    public function test_it_accepts_gnuboard_hashes_and_flags_them_for_rehash(): void
    {
        $hasher = new LegacyAwareHasher;
        $legacy = $this->gnuboardHash('secret-pass');

        $this->assertTrue($hasher->check('secret-pass', $legacy));
        $this->assertFalse($hasher->check('wrong-pass', $legacy));
        $this->assertTrue($hasher->needsRehash($legacy));
    }

    public function test_it_still_handles_bcrypt(): void
    {
        $hasher = new LegacyAwareHasher;
        $bcrypt = $hasher->make('secret-pass');

        $this->assertTrue($hasher->check('secret-pass', $bcrypt));
        $this->assertFalse($hasher->needsRehash($bcrypt));
    }
}
