<?php

declare(strict_types=1);

namespace ThiagoSuassuna\CryptographyLab\Tests\Encryption;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use ThiagoSuassuna\CryptographyLab\Encryption\AesGcmCipher;

final class AesGcmCipherTest extends TestCase
{
    private string $key;

    protected function setUp(): void
    {
        $this->key = random_bytes(32);
    }

    public function test_it_encrypts_and_decrypts_data(): void
    {
        $cipher = new AesGcmCipher($this->key);

        $plaintext = 'Confidential laboratory data';

        $encrypted = $cipher->encrypt($plaintext);
        $decrypted = $cipher->decrypt($encrypted);

        self::assertSame($plaintext, $decrypted);
    }

    public function test_it_generates_different_nonces(): void
    {
        $cipher = new AesGcmCipher($this->key);

        $first = $cipher->encrypt('same message');
        $second = $cipher->encrypt('same message');

        self::assertNotSame(
            $first['nonce'],
            $second['nonce']
        );
    }

    public function test_it_authenticates_additional_data(): void
    {
        $cipher = new AesGcmCipher($this->key);

        $encrypted = $cipher->encrypt(
            'document content',
            'document:123'
        );

        $decrypted = $cipher->decrypt(
            $encrypted,
            'document:123'
        );

        self::assertSame('document content', $decrypted);
    }

    public function test_it_rejects_incorrect_additional_data(): void
    {
        $cipher = new AesGcmCipher($this->key);

        $encrypted = $cipher->encrypt(
            'document content',
            'document:123'
        );

        $this->expectException(RuntimeException::class);

        $cipher->decrypt(
            $encrypted,
            'document:456'
        );
    }

    public function test_it_rejects_invalid_key_length(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new AesGcmCipher('short-key');
    }

    public function test_it_rejects_modified_ciphertext(): void
    {
        $cipher = new AesGcmCipher($this->key);

        $encrypted = $cipher->encrypt('original message');

        $encrypted['ciphertext'] = base64_encode(
            'modified message'
        );

        $this->expectException(RuntimeException::class);

        $cipher->decrypt($encrypted);
    }

    public function test_it_rejects_unsupported_payload_version(): void
    {
        $cipher = new AesGcmCipher($this->key);

        $encrypted = $cipher->encrypt('message');
        $encrypted['version'] = 2;

        $this->expectException(InvalidArgumentException::class);

        $cipher->decrypt($encrypted);
    }
}
