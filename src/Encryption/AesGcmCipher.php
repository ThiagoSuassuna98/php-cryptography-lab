
<?php

declare(strict_types=1);

namespace ThiagoSuassuna\CryptographyLab\Encryption;

use InvalidArgumentException;
use RuntimeException;

final class AesGcmCipher
{
    private const CIPHER = 'aes-256-gcm';
    private const KEY_LENGTH = 32;
    private const NONCE_LENGTH = 12;
    private const TAG_LENGTH = 16;

    public function __construct(
        private readonly string $key
    ) {
        if (strlen($this->key) !== self::KEY_LENGTH) {
            throw new InvalidArgumentException(
                'The AES-256-GCM key must contain exactly 32 bytes.'
            );
        }
    }

    public function encrypt(
        string $plaintext,
        string $aad = ''
    ): array {
        $nonce = random_bytes(self::NONCE_LENGTH);
        $tag = '';

        $ciphertext = openssl_encrypt(
            $plaintext,
            self::CIPHER,
            $this->key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            $aad,
            self::TAG_LENGTH
        );

        if (
            $ciphertext === false ||
            strlen($tag) !== self::TAG_LENGTH
        ) {
            throw new RuntimeException(
                'Encryption operation failed.'
            );
        }

        return [
            'version' => 1,
            'nonce' => base64_encode($nonce),
            'ciphertext' => base64_encode($ciphertext),
            'tag' => base64_encode($tag),
        ];
    }

    public function decrypt(
        array $payload,
        string $aad = ''
    ): string {
        if (($payload['version'] ?? null) !== 1) {
            throw new InvalidArgumentException(
                'Unsupported encrypted payload version.'
            );
        }

        foreach (['nonce', 'ciphertext', 'tag'] as $field) {
            if (
                !isset($payload[$field]) ||
                !is_string($payload[$field])
            ) {
                throw new InvalidArgumentException(
                    'Invalid encrypted payload.'
                );
            }
        }

        $nonce = base64_decode($payload['nonce'], true);
        $ciphertext = base64_decode($payload['ciphertext'], true);
        $tag = base64_decode($payload['tag'], true);

        if (
            $nonce === false ||
            $ciphertext === false ||
            $tag === false ||
            strlen($nonce) !== self::NONCE_LENGTH ||
            strlen($tag) !== self::TAG_LENGTH
        ) {
            throw new InvalidArgumentException(
                'Malformed encrypted payload.'
            );
        }

        $plaintext = openssl_decrypt(
            $ciphertext,
            self::CIPHER,
            $this->key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            $aad
        );

        if ($plaintext === false) {
            throw new RuntimeException(
                'Decryption or authentication failed.'
            );
        }

        return $plaintext;
    }
}
