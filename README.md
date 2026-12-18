<p align="center">
  <img
    src="./assets/PHP Cryptography Lab.png"
    alt="PHP Cryptography Lab - Cryptography and Security Engineering"
    width="100%"
  />
</p>

<div align="center">

# PHP Cryptography Lab

### Applied Cryptography · Application Security · PHP Engineering

<p align="center">
  <strong>Learning, implementing and testing cryptographic mechanisms in PHP.</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/OpenSSL-AES--256--GCM-721412?style=for-the-badge" alt="OpenSSL">
  <img src="https://img.shields.io/badge/Testing-PHPUnit-366488?style=for-the-badge&logo=php" alt="PHPUnit">
  <img src="https://img.shields.io/badge/License-MIT-blue?style=for-the-badge" alt="MIT License">
</p>

---

## 🇧🇷 Sobre o projeto

O **PHP Cryptography Lab** é um laboratório educacional dedicado ao estudo e à implementação de mecanismos criptográficos aplicados ao desenvolvimento de software com PHP.

O objetivo é demonstrar boas práticas de segurança, organização de código, proteção de informações e testes automatizados.

### Funcionalidades

- **AES-256-GCM:** criptografia autenticada de dados.
- **HMAC-SHA-256:** autenticação e verificação da integridade de mensagens.
- **Password Hashing:** geração e verificação de hashes de senhas.
- **Automated Testing:** testes automatizados com PHPUnit.
- **Security Documentation:** documentação sobre decisões e práticas de segurança.

## 🇺🇸 About the project

The **PHP Cryptography Lab** is an educational laboratory focused on studying and implementing cryptographic mechanisms for PHP software development.

Its goal is to demonstrate security best practices, clean code organization, information protection and automated testing.

### Features

- **AES-256-GCM:** authenticated data encryption.
- **HMAC-SHA-256:** message authentication and integrity verification.
- **Password Hashing:** secure password hashing and verification.
- **Automated Testing:** PHPUnit-based automated tests.
- **Security Documentation:** security practices and technical decisions.

---

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.3+ | Programming language |
| OpenSSL | Cryptographic operations |
| Composer | Dependency management |
| PHPUnit 11 | Automated testing |
| Git | Version control |

## 📁 Project Structure

```text
src/
├── Encryption/
├── Integrity/
└── Password/

tests/
├── Encryption/
├── Integrity/
└── Password/

docs/
├── ARCHITECTURE.md
└── SECURITY.md
```

## 🚀 Getting Started

### Requirements

- PHP 8.3 or newer.
- OpenSSL PHP extension.
- Composer 2.x.

### Installation

```bash
git clone https://github.com/ThiagoSuassuna98/php-cryptography-lab.git

cd php-cryptography-lab

composer install
```

### Run automated tests

```bash
composer test
```

## 🔐 Security Principles

- Use authenticated encryption.
- Generate cryptographically secure random nonces.
- Never reuse a nonce with the same AES-GCM key.
- Keep cryptographic keys outside source control.
- Use constant-time comparison for authentication tags.
- Never store plaintext passwords.
- Prefer established cryptographic libraries over custom algorithms.

## 📚 Documentation

- [Architecture](docs/ARCHITECTURE.md)
- [Security Guidelines](docs/SECURITY.md)

## 🎯 Project Scope

This is an educational laboratory. It is not intended to be used as a production cryptographic library without independent security review.

## 👨‍💻 Author

**Thiago Suassuna**

- [GitHub](https://github.com/ThiagoSuassuna98)
- [LUG Foundry](https://github.com/lugfoundry-hub)

---

<p align="center">
  <sub>Built for learning, experimentation and secure software engineering.</sub>
</p>
