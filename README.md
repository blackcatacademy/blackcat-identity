# BlackCat Identity

Centrální identity/consent hub, který sjednocuje profily, preference, zařízení, souhlasy a bezpečnostní metadata napříč aplikacemi. V `blackcat-core` už existují třídy jako `Security/Auth.php`, `Session`, `RBAC.php` – tento repozitář je jejich nadstavba, která poskytuje moderní API pro FE, mobilní aplikace i integrace do `blackcat-auth`, `blackcat-database` a `blackcat-messaging`.

## Co přináší

- **Profile graph** – uživatel ↔ organizace ↔ zařízení ↔ tokeny. Graph API (REST + GraphQL) se automaticky synchronizuje s `blackcat-database` a `blackcat-auth`.
- **Consent & preference store** – versionované consent artefakty, granularita (feature flag, marketing channel, legal basis) + audit migrace.
- **Identity Events** – change feed (CDC) publikovaný přes `blackcat-messaging`, snadno přihlásíš FE realtime (SSE/WebSocket).
- **Secure vault** – napojení na `blackcat-crypto` pro šifrovaná PII pole (adresy, kontakty) a KMS double-envelope.
- **SDK a UI kit** – TypeScript/React komponenty (profile form, consent banner), PHP SDK pro server-side modul.
- **Compliance ready** – data residency policies, erasure workflow, SAR export (zip + manifest).

## Struktura

```
blackcat-identity/
├── src/
│   ├── IdentityHub.php
│   ├── Contracts/
│   ├── Graph/
│   ├── Consent/
│   └── Sync/
├── docs/ROADMAP.md
├── README.md
├── composer.json
└── tests/
```

## Integrace

- **blackcat-auth** – IdentityHub obohacuje claims (display name, locale, feature flags) a řeší account linking / recovery flows.
- **blackcat-database / -sync** – poskytuje ETL definice, CDC feed + modul `IdentityModule` pro orchestraci migrací.
- **blackcat-crypto** – každá citlivá hodnota jde přes `CryptoManager` (slot `identity.pii.*`) a roty se schedulují v wrap queue.
- **blackcat-messaging** – identity events se publishují jako `identity.profile.updated`, `identity.consent.revoked`.

## Rychlý start

```bash
composer install
php bin/identity help
```

```php
use BlackCat\Identity\IdentityHub;
use BlackCat\Identity\Config\IdentityConfig;

$hub = IdentityHub::boot(IdentityConfig::fromEnv());
$profile = $hub->profiles()->upsert(['user_id' => 'u1', 'email' => 'alice@example.com']);
$hub->consents()->record('marketing.email', 'u1', true, 'ui-banner');
```

Roadmapu najdeš v `docs/ROADMAP.md`.
