# Architecture

## Overview

PHP Cryptography Lab follows a modular architecture based on
separation of responsibilities.

## Modules

### Encryption

Implements authenticated encryption using AES-256-GCM.

Responsibilities:
- Encryption and decryption.
- Nonce generation.
- Authentication tag validation.
- Additional Authenticated Data (AAD).

### Integrity

Implements message authentication using HMAC-SHA-256.

Responsibilities:
- Message signing.
- Signature verification.
- Constant-time comparison.

### Password

Uses PHP's native password API.

Responsibilities:
- Password hashing.
- Password verification.
- Rehash detection.

## Design Principles

- Single Responsibility Principle.
- Strict input validation.
- Explicit failure handling.
- Native cryptographic primitives.
- Automated testing.
