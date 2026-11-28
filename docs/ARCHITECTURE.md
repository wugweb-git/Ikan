# iKan Health — Comprehensive Architecture Overview

> **Audience**: Engineering Team, System Architects, AI Agents.
> **Last Updated**: November 2026.

---

## 1. System Ecosystem & Dual-Repository Architecture

iKan Health operates as a hybrid, distributed mental healthcare platform comprised of two dedicated repositories:

```
                                  USER BROWSERS & CLIENTS
                                             │
             ┌───────────────────────────────┴───────────────────────────────┐
             │                                                               │
      Public Traffic & Leads                                     Enrolled Patients & Members
             │                                                               │
             ▼                                                               ▼
   ┌───────────────────┐                                           ┌───────────────────┐
   │       ikan        │                                           │       ikan2       │
   │ (Parent / Hostinger) │                                        │ (Child / PWA App) │
   │ ikanhealth.in     │                                           │ app.ikanhealth.in │
   └─────────┬─────────┘                                           └─────────┬─────────┘
             │                                                               │
             │  • Marketing Pages & SEO (Rank Math)                          │  • Material 3 (M3) UI
             │  • Burnout Calculator & Therapist Hub                         │  • Daily Mood & Journal
             │  • Lead Capture (FluentCRM & Fluent Forms)                    │  • Equip Program Player
             │  • WordPress Block Theme ('demo')                             │  • Clinical Assessments
             │  • Authoritative MySQL DB (wp_ikan_*)                         │  • Capacitor Android Shell
             │  • Action Scheduler Login Sync Worker                         │  • Supabase Interim Buffer
             │                                                               │
             │ ◄────────────────── Event-Driven State Sync ──────────────────┤
             │     POST /wp-json/ikan/v1/sync/trigger or wp_login hook       │
             └───────────────────────────────────────────────────────────────┘
```

---

## 2. Parent Repository: `ikan` (WordPress & Clinical Authority)

### Infrastructure & Hosting
- **Target URL**: `https://ikanhealth.in`
- **Hosting**: Hostinger Cloud Enterprise (`46.28.45.135:65002`)
- **Runtime Environment**: PHP 8.3, LiteSpeed Web Server, MySQL 8.0, Redis Object Cache.
- **Git Branch**: `wordpress` (Production default branch).

### Core Components
1. **WordPress Block Theme (`demo`)**:
   - Location: `src/product/site/themes/demo/`.
   - Built as a Full Site Editing (FSE) block theme (`theme.json`, `templates/`, `parts/`).
   - Dynamically enqueues production-compiled Vite assets (`dist/assets/`) mapped through `theme-manifest.json`.
   - Adheres to the shared Google Material 3 typography (Sora and Manrope) and design tokens defined in `ikan2`.

2. **Authoritative Clinical Database Schema (`class-ikan-db-schema.php`)**:
   Patient health data and longitudinal scores are stored in dedicated custom MySQL tables:
   - `wp_ikan_assessment_results`: Stores completed clinical tests, raw item answers, calculated scores, and validated severity bands.
   - `wp_ikan_program_progress`: Stores active Equip program state, completed days, module reflections, and user ratings.
   - `wp_ikan_journals`: Stores encrypted daily mood entries, sleep metrics, and journal prompts.
   - `wp_ikan_wellness_scores`: Stores composite wellness index evaluations over time.

3. **Secure Custom Fields (SCF) on Member Profiles (`class-ikan-scf-fields.php`)**:
   Extends standard WordPress `wp_users` with 15 clinical fields grouped under `group_ikan_member_clinical`:
   - Program Pacing: `current_program`, `program_id`, `program_current_day`, `program_status`, `last_active_at`, `last_journal_date`.
   - Clinical Triaging: `latest_assessment`, `assessment_id`, `assessment_result_id`, `latest_score`, `latest_severity`, `scoring_matrix`, `clinical_risk_flag`.
   - Longitudinal Wellness: `wellness_index_score`.

4. **Event-Driven Member Synchronization Worker (`class-ikan-interim-sync.php`)**:
   - Captures `wp_login` events and unmarshals user state asynchronously via Action Scheduler (`as_enqueue_async_action`).
   - Exposes authenticated REST endpoint `POST /wp-json/ikan/v1/sync/trigger` to allow immediate PWA state flushing.
   - Automatically synchronizes member tags into FluentCRM following strict canonical naming conventions.

5. **Clinical Admin Dashboard Hub (`class-ikan-clinical-admin.php`)**:
   - Accessible in WordPress Admin under **iKAN Clinical** (`wp-admin/admin.php?page=ikan-clinical`).
   - Provides medical staff and clinical administrators with read-only overviews of patient progress, validated instrument registries, and cohort distributions.

---

## 3. Child Repository: `ikan2` (Member PWA & Native Android App)

### Infrastructure & Hosting
- **Target URL**: `https://app.ikanhealth.in`
- **Hosting**: Supabase Cloud Edge + Cloudflare.
- **Git Branch**: `main`.
- **Framework**: React 18, TypeScript, Vite, Tailwind CSS v4, Google Material 3 Design Tokens.
- **Native Shell**: Capacitor 6 (`com.ikan.wugweb` on Google Play Store).

### Roles & Responsibilities
- **Authenticated Experience**: Dedicated purely to enrolled members, active therapy clients, and corporate workplace program participants.
- **Interim State Buffer**: Acts as a high-concurrency, low-latency buffer for user interactions (e.g. daily mood swipes, audio module playback).
- **Offline First**: Utilizes local storage and IndexedDB via Capacitor storage plugins to ensure uninterrupted care access in low-connectivity areas.

---

## 4. Locked Clinical Framework

Clinical instruments and neurobehavioral algorithms are locked in source code to preserve clinical validity:

| Focus Area | Instrument | Key Metrics | Validated Range & Action Cutoff |
|---|---|---|---|
| Depression | **PHQ-9** | 9 Items (0–3 scale) | 0–4: Minimal, 5–9: Mild, 10–14: Moderate, 15–19: Moderately Severe, 20–27: Severe |
| Anxiety | **GAD-7** | 7 Items (0–3 scale) | 0–4: Minimal, 5–9: Mild, 10–14: Moderate, 15–21: Severe |
| Perceived Stress | **PSS-10** | 10 Items (0–4 scale) | 0–13: Low Stress, 14–26: Moderate Stress, 27–40: High Stress |
| Burnout | **BAT-23** | 23 Items (1–5 scale) | <2.59: Green (Healthy), 2.59–3.39: Orange (At Risk), ≥3.40: Red (Severe Burnout) |
| Sleep Disturbance | **SCI** | 8 Items (0–4 scale) | ≤16: Probable Insomnia Disorder, >16: Normal Sleep |
| Well-Being | **WHO-5** | 5 Items (0–5 scale) | <50%: Poor Well-Being (Depression Risk), ≥50%: Good Well-Being |

### FluentCRM Tagging Standard
Tags applied to member profiles follow the strict canonical pattern:
`assess:{$CODE}:{$SEVERITY}` (e.g. `assess:BAT-23:Orange`, `assess:PHQ-9:Moderate`).
Legacy unnormalized tags are scrubbed via automated cleanup routines.

---

## 5. Deployment Architecture

Deployments are executed exclusively through `bash scripts/deploy-prod.sh`. Direct manual FTP/SSH uploads or unverified pushes are strictly banned.

```
Developer / CI
     │
     ▼
scripts/deploy-prod.sh
     │
     ├── 1. scripts/deploy-guard.sh (Branch = wordpress, clean working tree, CI green)
     ├── 2. Vite Build & Manifest Generation (npm run build -> dist/assets/)
     ├── 3. Composer dependency check (src/product/site/themes/demo/)
     ├── 4. Rsync WordPress Theme to Hostinger
     ├── 5. Rsync Vite Assets to Hostinger public_html/assets/
     ├── 6. LiteSpeed Web Server Cache Flush
     └── 7. Automated HTTP 200 Smoke Tests (12 routes)
```
