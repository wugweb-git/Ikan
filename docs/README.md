# Technical Documentation Index (`docs/`)

This directory houses all technical specifications, architectural decisions, governance rules, and clinical audits for the **iKan Health** platform.

---

## 1. Core Documentation

| Document | Description |
|---|---|
| [`ARCHITECTURE.md`](ARCHITECTURE.md) | Comprehensive system architecture: Dual-repository structure (`ikan` vs `ikan2`), Hostinger WordPress deployment, and interim sync. |
| [`PROJECT-STRUCTURE.md`](PROJECT-STRUCTURE.md) | Complete directory layout, surface separation, and cross-surface boundary rules. |
| [`GOVERNANCE.md`](GOVERNANCE.md) | Engineering operating rules, incident retrospectives, and quality assurance principles. |
| [`BRAND.md`](BRAND.md) | Brand identity, typography, color palette, voice standards, and crisis resource protocols. |
| [`PENDING.md`](PENDING.md) | Engineering backlog, active investigations, and pending production tasks. |
| [`CHANGELOG.md`](CHANGELOG.md) | Chronological record of deployed production updates and feature releases. |
| [`SESSIONS.md`](SESSIONS.md) | Multi-session and multi-agent coordination protocol for atomic, isolated tasks. |
| [`vocabulary.md`](vocabulary.md) | Clinical block vocabulary, activity types, and interaction definitions. |

---

## 2. Systems Audits & Architecture Deep-Dives (`docs/systems/`)

The `docs/systems/` folder contains in-depth documentation and technical audits of specific platform subsystems:

| Document | Scope & System Covered |
|---|---|
| [`url-map.md`](systems/url-map.md) | Complete URL routing map across public marketing, enterprise, and admin surfaces. |
| [`scoring-engine.md`](systems/scoring-engine.md) | Clinical assessment scoring formulas, severity band cutoffs, and instrument profiles. |
| [`rule-engine.md`](systems/rule-engine.md) | Category and severity matching rules for Equip program recommendations. |
| [`recommendation-engine.md`](systems/recommendation-engine.md) | Assessment evaluation and personalized program matching algorithms. |
| [`ikan-wellness-score.md`](systems/ikan-wellness-score.md) | Composite longitudinal wellness index scoring model. |
| [`metadata-catalog.md`](systems/metadata-catalog.md) | Admin taxonomy, categories, concerns, and catalog classifications. |
| [`mood-checkin.md`](systems/mood-checkin.md) | Daily mood tracking, check-in scales, and journal schemas. |
| [`builder-editor-architecture.md`](systems/builder-editor-architecture.md) | Interactive curriculum day composer and block editing architecture. |
| [`block-architecture.md`](systems/block-architecture.md) | Block primitive taxonomy and interactive UI activity models. |
| [`recommendation-frontend-vs-backend.md`](systems/recommendation-frontend-vs-backend.md) | Comparison of client-side vs server-side assessment evaluation paths. |
| [`schema-relations.md`](systems/schema-relations.md) | Historical entity relationship registry and data footprint audit. |
| [`health-connect.md`](systems/health-connect.md) | Google Fit and Android Health Connect biometric integration specs. |

---

## 3. Root-Level Reference Files

Outside `docs/`, primary operating instructions are located at:
- [`CLAUDE.md`](../CLAUDE.md) — Main developer and AI coding instructions (stack, clinical rules, deploy scripts).
- [`AGENTS.md`](../AGENTS.md) — Pointer to hard rules and agent guidelines.
- [`README.md`](../README.md) — Repository entry point and ecosystem overview.
