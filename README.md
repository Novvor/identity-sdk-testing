# Novvor Identity SDK Testing

Development-only fakes and fixtures for Novvor Identity SDK consumers. Fixtures
contain no production credentials, private keys, personal data, or reusable
secrets. Do not add this package to production dependencies.

```bash
composer require --dev novvor/identity-sdk-testing
```

The package provides deterministic protocol-shaped data, not a security bypass
and not an in-memory replacement for the real Identity service.
