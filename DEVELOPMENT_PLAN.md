# ToolNest India — Master Development Plan

## Architecture Strategy
ToolNest India is built as a **Modular Monolith** on **PHP 8.3, Laravel 13, MySQL, Blade, Alpine.js, and Tailwind CSS**, engineered to deploy cleanly on **Hostinger Shared Hosting** and **Windows + XAMPP** without requiring PostgreSQL, Redis, or Docker.

## Phased Delivery Roadmap

### Phase 1: Laravel Foundation, Database, Authentication & Custom Design
- Laravel 13 bootstrap, modular service registration, MySQL configuration, security headers middleware, and private non-public storage disks.
- Premium Light Theme layout in Blade + Alpine.js + Tailwind CSS (White `#FFFFFF`, Indigo-Blue `#1E40AF`, Violet `#6D28D9`, Plus Jakarta Sans / DM Sans / JetBrains Mono).

### Phase 2: Admin Panel, Roles, Categories & Tool Registry
- RBAC roles (`super_admin`, `admin`, `content_editor`, `exam_verifier`, `moderator`) with fine-grained permissions and Policies.
- `ToolManager`, `ToolRegistry`, `ToolInterface`, `ToolResolver`, and `ModuleManager` registering all 7 domain modules and 25 tools.

### Phase 3: Exam Database & Versioned Preset Engine
- Dynamic Exam Boards, Categories (SSC, UPSC, Railway, Banking, Police, Defence, NEET, JEE, CUET, CBSE, State Boards, School Admissions, Scholarships, State Govt, Other), Exams, Sessions, Document Types, and Official Sources.
- Versioned `exam_presets`, `preset_versions`, `preset_rules`, `preset_verifications`, and `preset_change_logs` enforcing source citations and manual-review states.

### Phase 4: Image Tools & Exam-Specific Photo/Signature Workflow
- 10-step guided workflow: Exam Board -> Exam -> Session -> Document Type -> Upload -> Auto-apply verified preset -> Preview -> Rule-permitted Crop -> Generate -> Expiring Token Download.
- Live-capture-only instructions without fake photo replacement, quality-loss warnings, and zero identity alteration.

### Phase 5: Indian PDF System & Document Preparation
- PHP 8.3 compatible PDF services (FPDF, FPDI, Smalot PDFParser) with shared-hosting guardrails (15 MB max, 50 pages max).
- PDF Compress, Merge, Split, Page Extract, Rotate, PDF to JPG, JPG to PDF, Photo ID PDF, Certificate PDF, Multi-document PDF, and Page Reorder.

### Phase 6: Remaining Developer, SEO, Text & Calculator Tools
- Developer (5): JSON Formatter, Base64, URL Encode/Decode, HTML Entity Converter, UUID Generator.
- SEO (5): Meta Tag Generator, Meta Tag Analyzer, Robots.txt Generator, XML Sitemap Generator, Schema Generator.
- Text & Calculators (5): Word Counter, Case Converter, Duplicate Line Remover, Age Calculator (exam cut-off date aware), Percentage Calculator.

### Phase 7: Content Management & SEO System
- Unique Content IDs, similarity checking, source citations, editorial review, revision history, approval workflow, and update reminders supporting 7,000+ word deep guides.
- Dynamic XML sitemap, canonical tags, Open Graph tags, JSON-LD structured data, and internal linking.

### Phase 8: User Dashboard (`/account`)
- Profile, Saved Exams, Saved Presets, Processing History, Download History, Favorites, Orders, Payment History, Subscriptions, Support Tickets, and Account Deletion.

### Phase 9: Cashfree, Razorpay & PayU Integrations
- Unified `PaymentGatewayInterface` with separate sandbox/live adapters, encrypted credentials, server-authoritative order amounts, raw webhook verification, idempotency, refunds, and immutable payment audit trail.

### Phase 10: Affiliate Management & AdSense Readiness
- Networks, campaigns, placements, click analytics, clear affiliate disclosures, AdSense responsive containers, strict ad exclusion zones, and all required legal/trust pages.

### Phase 11: Security, Performance & Automated Tests
- MIME/magic-byte validation, private non-public storage, random filenames, expiring download tokens, SSRF/XSS/CSRF defenses, cron cleanup, and PHPUnit Feature/Unit/Security/Payment test suites.

### Phase 12: Hostinger Deployment & Production Validation
- `public_html` document root isolation, cron setup (`schedule:run`), `.env.example`, `INSTALLATION.md`, `HOSTINGER_DEPLOYMENT.md`, `BACKUP_AND_RESTORE.md`, and `THIRD_PARTY_LICENSES.md`.
