# Database Structure (MySQL)

Laravel migrations in `database/migrations/` serve as the single source of truth across 34+ relational MySQL tables:
- **RBAC & Auth**: `users`, `roles`, `permissions`, `role_permission`, `sessions`, `jobs`, `activity_logs`
- **Exam Preset Engine**: `exam_boards`, `exam_categories`, `exams`, `exam_sessions`, `document_types`, `official_sources`, `exam_presets`, `preset_versions`, `preset_rules`, `preset_verifications`, `preset_change_logs`
- **Tools & File Security**: `categories`, `tools`, `tool_settings`, `tool_usages`, `temporary_files`, `processing_jobs`, `user_saved_exams`, `user_favorites`
- **CMS & SEO**: `content_articles`, `content_sources`, `content_reviews`, `content_revisions`
- **Payments & Billing**: `payment_gateways`, `plans`, `subscriptions`, `payment_orders`, `payments`, `payment_webhook_events`, `refunds`
- **Monetization & Support**: `affiliates`, `affiliate_campaigns`, `affiliate_placements`, `affiliate_clicks`, `ad_placements`, `support_tickets`
