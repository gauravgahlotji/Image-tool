# ToolNest India — Modular Monolith Architecture

ToolNest India runs as a unified Laravel 13 application organized into domain-isolated modules (`ExamTools`, `ImageTools`, `PDFTools`, `DeveloperTools`, `SEOTools`, `TextTools`, `CalculatorTools`) orchestrated by `App\Core\ModuleManager` and `App\Core\ToolManager`.

- **HTTP Layer**: `app/Http/Controllers/{Frontend,Exam,Tools,Admin,User,Payment}` + RBAC/Security Middleware.
- **Domain Services**: `app/Services/{Exam,Preset,Content,Files,Payments,Affiliate,SEO}`.
- **Persistence**: MySQL 8 via Laravel Migrations (`database/migrations/`).
- **Private File Isolation**: Non-public `storage/app/{temporary,processed,private,exam-notifications}` served solely through expiring token routes.
