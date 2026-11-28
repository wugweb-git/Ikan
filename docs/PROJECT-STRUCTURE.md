# iKan Health — Project Structure

> **Audience**: All developers & AI agents contributing to iKan.
> **Key Principle**: Dual-repository architecture (`ikan` for WordPress Marketing & Clinical Authority; `ikan2` for Member PWA & Android Shell).

The frontend and CMS surfaces are separated by strict boundary rules to prevent unwanted coupling.

---

## 1. High-Level Workspace Structure

```
ikan/
├── AGENTS.md · CLAUDE.md      # Operating rules, stack specification, clinical guidelines
├── README.md                  # Ecosystem overview, architecture, and deployment guide
├── index.html                 # Vite HTML entry point (GA tag, typography tokens, OG meta)
├── vite.config.ts             # Vite build pipeline and alias resolution
├── tsconfig.json              # TypeScript compilation configuration
├── eslint.config.js           # Lint configuration and boundary enforcement
├── package.json               # Node packages and ratchet verification scripts
├── scripts/                   # Verification ratchets & deployment automation
│   ├── deploy-prod.sh         # Production deploy script to Hostinger Cloud
│   ├── deploy-guard.sh        # Safety verification guard
│   ├── baselines/             # Ratchet baseline counters (typecheck, rawhex, etc.)
│   ├── check-design-compliance.mjs # Cross-repo design and PWA compliance checks
│   ├── sync-design-tokens.mjs # Synchronizes design tokens from ikan2
│   └── update-theme-manifest.mjs   # Generates theme-manifest.json for Vite assets
├── docs/                      # Architectural specs, governance rules, and clinical audits
│   ├── ARCHITECTURE.md        # Deep-dive two-tier architecture specification
│   ├── PROJECT-STRUCTURE.md   # This document
│   ├── GOVERNANCE.md          # Engineering rules, lessons learned, and incident retros
│   ├── PENDING.md             # Active engineering backlogs
│   ├── CHANGELOG.md           # Dated production release history
│   ├── SESSIONS.md            # Multi-agent session protocol
│   └── systems/               # Specific system technical audits and notes
└── src/                       # Application source code
```

---

## 2. Source Code Organization (`src/`)

```
src/
├── App.tsx                    # Composition root: routing dispatcher, provider tree, MemberRedirect
├── main.tsx                   # Client entry: loads design styles and mounts React DOM
│
├── admin/                     # CLINICAL & ADMIN SURFACE — ikanhealth.in/admin
│   ├── shell/                 # AdminDashboard layout, routing, AdminGate, navigation
│   ├── ui/                    # Shared administrative primitives, DataTable, kit
│   ├── block-builder/         # Curriculum day composer and block editors
│   ├── block-types/           # Block definitions (check-in scales, exercises, reflections)
│   ├── programs/              # Equip program editor and preview players
│   ├── assessments/           # Clinical assessment editor and scoring inspection
│   └── engines/               # Clinical scoring and recommendation rule engines
│
├── product/
│   ├── site/                  # MARKETING, CMS & THEME SURFACE — ikanhealth.in
│   │   ├── pages/             # Public pages (Homepage, About, Services, Assessments, Equip,
│   │   │                      #   Consultation, Resources, FAQ, Legal, BurnoutCostCalculator,
│   │   │                      #   TherapistPartnership, ProfessionalApplication)
│   │   ├── ui/                # Marketing UI kit (Header, Footer, PageHero, Container, Icon)
│   │   ├── content/           # Static content catalogs, CMS defaults, and navigation lists
│   │   └── themes/demo/       # WordPress Block Theme 'demo' deployed to Hostinger:
│   │       ├── style.css      # Theme definition header & core WordPress styles
│   │       ├── theme.json     # Full-site editing tokens (colors, typography, spacing)
│   │       ├── functions.php  # Theme setup, Vite asset enqueuing, script translations
│   │       ├── composer.json  # Theme PHP dependencies
│   │       ├── templates/     # Full Site Editing templates (index.html, single.html, etc.)
│   │       ├── parts/         # Block template parts (header.html, footer.html)
│   │       ├── includes/      # Core clinical backend architecture:
│   │       │   ├── class-ikan-db-schema.php      # Custom MySQL schema (wp_ikan_*)
│   │       │   ├── class-ikan-interim-sync.php   # Login sync worker & Action Scheduler
│   │       │   ├── class-ikan-scf-fields.php     # Secure Custom Fields on wp_users
│   │       │   ├── class-ikan-clinical-admin.php # iKAN Clinical admin dashboard menu
│   │       │   └── class-ikan-rest-api.php       # Custom REST endpoints for resources & sync
│   │       └── assets/        # Theme stylesheets, Storybook link, and static icons
│   │
│   ├── org/                   # B2B WORKPLACE ORGANIZATIONAL PORTAL — ikanhealth.in/org
│   │   ├── OrgPortal.tsx      # Corporate workplace burnout and wellness dashboard
│   │   ├── api.ts             # Organizational analytics and cohort endpoints
│   │   └── auth.tsx           # Enterprise authentication flow
│   │
│   └── app/                   # MEMBER APP (LEGACY SHELL / REDIRECT BRIDGE)
│       └── shell/             # Maintained for architectural compatibility and clean redirects:
│                              # Authenticated member routes (/dashboard, /login, /signup,
│                              # /timeline, /learning-diary) redirect to app.ikanhealth.in (ikan2)
│
└── shared/                    # SINGLETON INFRASTRUCTURE (No shared UI)
    ├── api/                   # API clients, TypeScript definitions, storage helpers
    └── state/                 # Authentication and notification context providers
```

---

## 3. Surface Boundary Rules

Boundary rules are enforced by linting (`npm run lint:boundary`) to prevent tight coupling across disparate surfaces:

| Surface | May Import | May NOT Import |
|---|---|---|
| `admin/` | Itself, `shared/` | `product/site/`, `product/org/` (except program renderers for preview) |
| `product/site/` | Itself, `shared/` | `admin/`, `product/app/` |
| `product/org/` | Itself, `shared/` | `admin/`, `product/app/` |
| `product/app/` | Itself, `shared/` | `admin/`, `product/site/` |
| `shared/` | Itself only | Any surface (`admin/`, `product/`) |

*Note: `App.tsx` serves as the composition root and is exempt from boundary restrictions.*

---

## 4. Relationship with the Child Repository (`ikan2`)

- **`ikan` (This Repo)**:
  - Manages the authoritative data layer, public marketing funnels, and enterprise corporate offerings.
  - Houses the WordPress theme, custom MySQL clinical tables, and FluentCRM automated communication sequences.
- **`ikan2` (Child Repo)**:
  - Repository location: `https://github.com/wugweb-git/ikan2` (Local: `/Users/abcom/Documents/GitHub/ikan2`).
  - Implements the complete Google Material 3 (M3) design system.
  - Powers `https://app.ikanhealth.in` and compiles to Android APK/AAB via Capacitor.
  - Acts as the client test-taker and daily journal shock absorber, unmarshaling data into `ikan` on user login.
