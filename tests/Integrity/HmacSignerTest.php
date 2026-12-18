<?php

declare(strict_types=1);

namespace ThiagoSuassuna\CryptographyLab\Tests\Integrity;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use ThiagoSuassuna\CryptographyLab\Integrity\HmacSigner;

final class HmacSignerTest extends TestCase
{
    public function test_it_signs_and_verifies_a_message(): void
    {
        $signer = new HmacSigner(random_bytes(32));

        $message = 'Integrity verification';

        $signature = $signer->sign($message);

        self::assertTrue(
            $signer->verify($message, $signature)
        );
    }

    public function test_it_rejects_a_modified_message(): void
    {
        $signer = new HmacSigner(random_bytes(32));

        $signature = $signer->sign('original');

        self::assertFalse(
            $signer->verify('modified', $signature)
        );
    }

    public function test_it_rejects_an_invalid_signature(): void
    {
        $signer = new HmacSigner(random_bytes(32));

        self::assertFalse(
            $signer->verify('message', 'invalid-signature')
        );
    }

    public function test_it_rejects_an_empty_key(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new HmacSigner('');
    }
}
