# Security Guidelines

## Key Management

- Never commit cryptographic keys.
- Never embed production secrets in source code.
- Use a secure secret-management mechanism.
- Restrict access to key material.
- Plan key rotation and backup procedures.

## AES-256-GCM

- Use a fresh, cryptographically random 12-byte nonce.
  for every encryption under a given key.
- Never reuse a key/nonce pair.
- Use a 16-byte authentication tag.
- Reject modified ciphertext and invalid authentication tags.
- Authenticate relevant external context through AAD.

## HMAC-SHA-256

- Use a high-entropy secret key.
- Never use passwords directly as HMAC keys.
- Verify signatures with constant-time comparison.
- Protect the shared secret against unauthorized access.

## Passwords

- Never store plaintext passwords.
- Use password_hash() and password_verify().
- Rehash when the configured default algorithm changes.
- Apply appropriate password length and rate-limit policies.

## Scope

This repository is educational. Production deployment requires
independent security review, operational controls and threat modeling.
