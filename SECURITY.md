# Security Architecture & Hardening (`SECURITY.md`)

1. **Private Non-Public File Storage**: Uploaded photographs, signatures, and PDFs reside inside `storage/app/temporary` and `storage/app/processed` outside the web root.
2. **MIME & Binary Magic-Byte Validation**: `SecureFileService` validates both `finfo` MIME types and binary file headers (`\xFF\xD8\xFF` JPEG, PNG signature, `%PDF-`) to block disguised PHP/script uploads.
3. **Expiring Signed Download Tokens**: Output files are served exclusively via UUID tokens (`/download/{token}`) with 30-minute TTL and `X-Content-Type-Options: nosniff`.
4. **Automated Retention Purge**: Temporary files are permanently deleted after 30–60 minutes via cron unless a signed-in user explicitly opts into retention.
5. **Payment Security**: Gateway credentials are encrypted via Laravel `Crypt` (`AES-256-CBC`). Order amounts are calculated strictly on the server from `plans.price_paise`. Webhook endpoints verify raw request signatures and enforce idempotency via `payment_webhook_events(gateway_code, event_id)` unique constraints.
6. **RBAC & Audit Logs**: Administrative routes enforce role middleware (`super_admin`, `admin`, `content_editor`, `exam_verifier`, `moderator`) and Policies, recording mutations in `activity_logs` and `preset_change_logs`.
7. **SSRF, XSS & CSRF Protection**: Tools operate on uploaded/pasted payloads without arbitrary outbound URL fetching; Blade escapes output by default; rate limiters protect processing and checkout routes.
