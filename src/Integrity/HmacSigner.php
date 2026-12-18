<?php

declare(strict_types=1);

namespace ThiagoSuassuna\CryptographyLab\Integrity;

use InvalidArgumentException;

final class HmacSigner
{
    public function __construct(
        private readonly string $key
    ) {
        if ($this->key === '') {
            throw new InvalidArgumentException(
                'The HMAC key cannot be empty.'
            );
        }
    }

    public function sign(string $message): string
    {
        return hash_hmac(
            'sha256',
            $message,
            $this->key
        );
    }

    public function verify(
        string $message,
        string $signature
    ): bool {
        $expected = $this->sign($message);

        return hash_equals($expected, $signature);
    }
}
