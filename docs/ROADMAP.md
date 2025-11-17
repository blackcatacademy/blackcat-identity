# BlackCat Identity – Roadmap

## Stage 1 – Bootstrapping (in progress)
- `IdentityConfig` + `IdentityHub::boot()` – načítání tenancy, crypto slotů, default sync policies.
- Profile repository (Postgres) + encrypted attributes (delegace na `blackcat-crypto`).
- CLI skeleton `bin/identity` (`profile:get`, `consent:list`) a základní PHPUnit testy.

## Stage 2 – Consent & Preference API
- Consent store s versionováním, reason codes, evidence attachments (signed via `blackcat-crypto`).
- REST/GraphQL endpoints (`/profiles`, `/consents`, `/devices`) + FE SDK (TypeScript) generovaný z schema.
- Notification hooks (`blackcat-messaging`) při každé změně (opt-in/out, device registration).

## Stage 3 – Identity Graph & Federation
- Graph storage (Neo4j / JanusGraph modul nebo Postgres ltree fallback) popisující vztahy user↔org↔device↔session.
- Federation connectors (SCIM import/export, HR feed ingestion, directory sync) s conflict resolution.
- Policy engine (residency, retention) a auto-remediation (anonymizace, erasure requests).

## Stage 4 – Privacy Ops & Compliance
- Self-service SAR export (zip + manifest), erasure workflow orchestrace s `blackcat-database-sync`.
- Consent intelligence: diff dashboard, A/B store, legal basis planner.
- Audit ledger + tamper-proof proofs via `blackcat-crypto` multi-layer envelope (hash anchoring).

## Stage 5 – Intelligent Profiles & Signals
- Behavior/feature flag store, experimentation linking (Segment/LaunchDarkly parity) – nativní modul.
- Device trust signals, risk scoring (UEBA), integration s `blackcat-auth` adaptive auth.
- Offline/edge sync: mobile SDK, conflict resolution, `identity-sync` worker pro air-gapped prostředí.
