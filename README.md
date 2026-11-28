# iKan Health (ikan)

[ikanhealth.in](https://ikanhealth.in) — India's evidence-based mental healthcare platform: clinical screening assessments, structured self-paced "Equip" neurobehavioral programs, workplace burnout interventions, and licensed practitioner consultations.

> ⚠️ **CRITICAL ARCHITECTURAL RULES**
> 1. **Production branch is `wordpress`** (GitHub default). Pushing to any other branch does not deploy.
> 2. **Deploy strictly via `bash scripts/deploy-prod.sh`** — invokes `scripts/deploy-guard.sh` before rsyncing built assets and theme files to Hostinger Cloud production.
> 3. **The Two-Repo Architecture (`ikan` and `ikan2`)**:
>    - **`ikan` (This repository — Parent)**: Hostinger WordPress core (`ikanhealth.in`), marketing pages, clinical authority, SEO & meta, FluentCRM/Fluent Forms lead capture, organizational portal, and the `wp_ikan_*` custom MySQL clinical schema.
>    - **`ikan2` (Child repository — Member PWA & Native App)**: Authenticated member experience (`app.ikanhealth.in`), Google Play Store Android app (`com.ikan.wugweb`), Material 3 (M3) design system, and Supabase interim buffer.

---

## The Dual-Repository Architecture

iKan operates across two specialized, synchronized repositories:

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                       iKan Health Digital Ecosystem                         │
└──────────────────────────────────────┬──────────────────────────────────────┘
                                       │
                 ┌─────────────────────┴─────────────────────┐
                 │                                           │
                 ▼                                           ▼
┌─────────────────────────────────┐         ┌─────────────────────────────────┐
│     ikan (Parent Repository)     │         │   ikan2 (Child Repository)      │
├─────────────────────────────────┤         ├─────────────────────────────────┤
│ Surface: https://ikanhealth.in  │         │ Surface: https://app.ikanhealth │
│ Hosting: Hostinger Cloud (PHP8) │         │ Hosting: Supabase + Cloudflare  │
│ Branch:  wordpress (Default)    │         │ Branch:  main (Default)         │
│ Core:    WordPress Block Theme  │         │ Core:    React 18 + TS + Vite   │
│          ('demo') + Vite Assets │         │ Shell:   Capacitor (Android)    │
│ System:  FluentCRM, FluentForms │         │ Design:  Google Material 3 (M3) │
│          Rank Math, SCF Fields  │         │ Audience: Enrolled Members &    │
│ DB:      Authoritative MySQL    │         │           Assessment Takers     │
│          tables (wp_ikan_*)     │         │                                 │
└────────────────┬────────────────┘         └────────────────┬────────────────┘
                 │                                           │
                 │ ◄─────── Event-Driven Member Sync ────────┤
                 │   (wp_login / Action Scheduler / REST)    │
                 │   PWA Buffer unmarshals to MySQL tables   │
                 └───────────────────────────────────────────┘
```

### 1. `ikan` — Marketing, Clinical Authority & Backend Services
- **Surface**: `https://ikanhealth.in`
- **Hosting**: Hostinger Cloud (`46.28.45.135:65002`) running PHP 8.3, LiteSpeed Web Server, and MySQL.
- **Role**:
  - Public marketing site, editorial articles, FAQs, and SEO-optimized routes.
  - Interactive tools: Workplace Burnout Cost Calculator, Therapist Partnership Charter & 11-step Provider Application Wizard, Organization Portal (`/org`).
  - Authoritative clinical storage: Custom MySQL schema (`wp_ikan_assessment_results`, `wp_ikan_program_progress`, `wp_ikan_journals`, `wp_ikan_wellness_scores`).
  - Member profile enrichment via Secure Custom Fields (SCF) on `wp_users` (`group_ikan_member_clinical`).
  - Lead capture, automated clinical email drip campaigns, and tagging via FluentCRM.
  - REST API (`/wp-json/ikan/v1/*`) exposing resources, calculators, and sync endpoints.
  - Theme: Modern WordPress block theme `demo` (`src/product/site/themes/demo/`) sharing design tokens with `ikan2`.

### 2. `ikan2` — Member PWA & Android Application
- **Surface**: `https://app.ikanhealth.in`
- **Platform**: React 18, TypeScript, Vite, Capacitor Native Shell (Android App ID: `com.ikan.wugweb` on Google Play).
- **Role**:
  - Authenticated patient/member experience.
  - Daily mood check-in & journal with biometric emotional tracking.
  - Interactive Equip program player (14-day and 28-day structured cognitive neurobehavioral modules).
  - Clinical assessment taking experience (PHQ-9, GAD-7, PSS-10, BAT-23, SCI, WHO-5).
  - Offline-first caching and Supabase interim buffer (shocks mobile state and synchronizes to authoritative WordPress MySQL upon user sign-in or session renewal).

---

## Locked Clinical Framework

Clinical instruments, scoring algorithms, severity thresholds, and Equip curricula are **strictly immutable and locked** in code:

| Condition / Focus | Validated Instrument | Acronym | Questions | Clinical Cutoff Matrix |
|---|---|---|---|---|
| Depression & Low Mood | Patient Health Questionnaire-9 | **PHQ-9** | 9 | None (0-4), Mild (5-9), Moderate (10-14), Moderately Severe (15-19), Severe (20-27) |
| Anxiety & Worry | Generalized Anxiety Disorder-7 | **GAD-7** | 7 | Minimal (0-4), Mild (5-9), Moderate (10-14), Severe (15-21) |
| Perceived Stress | Perceived Stress Scale-10 | **PSS-10** | 10 | Low (0-13), Moderate (14-26), High (27-40) |
| Workplace Burnout | Burnout Assessment Tool-23 | **BAT-23** | 23 | Green/Low (<2.59), Orange/At-Risk (2.59-3.39), Red/Severe (≥3.40) |
| Sleep Quality & Insomnia | Sleep Condition Indicator | **SCI** | 8 | Probable Insomnia (≤16), Good Sleep (>16) |
| Work-Life Balance | WHO Well-Being Index | **WHO-5** | 5 | Poor Well-Being (<50%), Good Well-Being (≥50%) |
| General Screening | Mental Health Screening Battery | **General-Concern** | Multi | Triaged composite severity |

> **FluentCRM Canonical Tagging Standard**: Member assessments are automatically tagged as `assess:{$CODE}:{$SEVERITY}` (e.g. `assess:PHQ-9:Moderate`, `assess:BAT-23:Severe`). Raw slug tags are strictly prohibited.

---

## Running & Developing

### Prerequisites
- Node.js 20+
- npm 10+
- Composer (for WordPress theme PHP dependencies in `src/product/site/themes/demo`)

### Development Server
```bash
npm install
npm run dev          # Starts local Vite development server
```

### Production Build
```bash
npm run build        # Compiles production assets into dist/
```

### Verification & Ratchets
All changes must pass the strict CI quality gates before deployment:
```bash
npm test                 # Run 149+ unit tests
npm run typecheck        # Verify TypeScript against ratchet baseline
npm run lint:design      # Runs contrast, raw-hex, a11y, and design compliance gates
npm run lint:scriptpaths # Verifies all referenced script paths exist
npm run lint:boundary    # Validates architectural boundary crossings
```

---

## Deployment (`scripts/deploy-prod.sh`)

Deployments to Hostinger production are guarded and automated. Never rsync or upload files directly.

```bash
bash scripts/deploy-prod.sh
```

### What `deploy-prod.sh` does:
1. **Invokes `deploy-guard.sh`**:
   - Confirms you are on branch `wordpress`.
   - Confirms the working tree is clean.
   - Confirms local branch is synchronized with `origin/wordpress`.
   - Confirms CI run status for the current commit is green.
2. **Builds Frontend Assets**: Compiles Vite assets and generates `theme-manifest.json`.
3. **Installs Theme Dependencies**: Runs `composer install --no-dev --optimize-autoloader` in `src/product/site/themes/demo/` if needed.
4. **Syncs Theme & Dist Assets**: Rsyncs theme files and compiled `dist/assets/` to `/home/u544169507/domains/ikanhealth.in/public_html/`.
5. **Purges Caches**: Clears LiteSpeed and CDN caches on the live server.
6. **Performs Smoke Verification**: Validates HTTP 200 responses across 12 core production routes (`/`, `/about`, `/contact`, `/services`, `/assessments`, `/equip`, `/consultation`, `/resources`, `/burnout-calculator`, `/therapist-partnership`, `/join/partner`, `/org`).

---

## Repository Structure

```
ikan/
├── AGENTS.md · CLAUDE.md      # Agent & developer operating instructions
├── README.md                  # This document
├── index.html                 # Vite shell entry (Sora/Manrope typography, OG meta)
├── vite.config.ts             # Vite build configuration
├── package.json               # Node dependencies and ratchet scripts
├── scripts/                   # CI ratchets, deployment guard, and sync tooling
│   ├── deploy-prod.sh         # Guarded production deployment script
│   ├── deploy-guard.sh        # Deployment safety verification
│   ├── baselines/             # Ratchet baseline counters (typecheck, rawhex, etc.)
│   ├── sync-design-tokens.mjs # Cross-repo design token sync from ikan2
│   └── check-design-compliance.mjs # PWA, M3 token, and viewport compliance check
├── docs/                      # Technical documentation & clinical architecture
│   ├── ARCHITECTURE.md        # Deep-dive two-repo system architecture
│   ├── PROJECT-STRUCTURE.md   # Surface boundaries and directory layout
│   ├── GOVERNANCE.md          # Engineering rules and incident retrospectives
│   ├── PENDING.md             # Active work items and task tracking
│   ├── CHANGELOG.md           # Dated changelog of production releases
│   └── SESSIONS.md            # Session coordination protocols
└── src/
    ├── App.tsx                # Composition root & client-side route dispatcher
    ├── main.tsx               # Client entry point
    ├── admin/                 # Clinical admin tools, builders, and scoring engines
    ├── product/
    │   ├── site/              # Marketing website & WordPress block theme
    │   │   ├── pages/         # Public pages (TherapistPartnership, BurnoutCostCalculator, etc.)
    │   │   ├── ui/            # Reusable UI primitives, styling, and icons
    │   │   ├── content/       # Static content catalogs and CMS defaults
    │   │   └── themes/demo/   # Hostinger WordPress block theme (PHP + templates)
    │   ├── org/               # Organization Portal (B2B workplace wellness)
    │   └── app/               # Legacy member app shell (redirects to app.ikanhealth.in)
    └── shared/                # Shared utilities, API types, and client singletons
```

---

## License & Attributions
- Built with [React](https://react.dev/), [TypeScript](https://www.typescriptlang.org/), and [Tailwind CSS](https://tailwindcss.com/).
- UI primitives adapted from [Radix UI](https://www.radix-ui.com/) under the MIT License.
- Icons by [Lucide](https://lucide.dev/) under the ISC License.
- Clinical assessments implemented under fair-use scientific research guidelines.
