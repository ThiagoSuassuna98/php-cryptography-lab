<?php

declare(strict_types=1);

namespace ThiagoSuassuna\CryptographyLab\Tests\Password;

use PHPUnit\Framework\TestCase;
use ThiagoSuassuna\CryptographyLab\Password\PasswordHasher;

final class PasswordHasherTest extends TestCase
{
    public function test_it_hashes_a_password(): void
    {
        $hasher = new PasswordHasher();

        $hash = $hasher->hash('Correct-Horse-Battery-42!');

        self::assertNotSame(
            'Correct-Horse-Battery-42!',
            $hash
        );

        self::assertNotEmpty($hash);
    }

    public function test_it_verifies_a_correct_password(): void
    {
        $hasher = new PasswordHasher();

        $password = 'Correct-Horse-Battery-42!';
        $hash = $hasher->hash($password);

        self::assertTrue(
            $hasher->verify($password, $hash)
        );
    }

    public function test_it_rejects_an_incorrect_password(): void
    {
        $hasher = new PasswordHasher();

        $hash = $hasher->hash('Correct-Horse-Battery-42!');

        self::assertFalse(
            $hasher->verify('Wrong-Password', $hash)
        );
    }
}
