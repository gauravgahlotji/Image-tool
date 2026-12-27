<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliates', function (Blueprint $table) {
            $table->id();
            $table->string('network_name', 100);
            $table->string('product_name', 160);
            $table->string('affiliate_url', 500);
            $table->text('disclosure_label')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('affiliate_campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('affiliates')->cascadeOnDelete();
            $table->string('campaign_name', 140);
            $table->string('banner_image_path', 255)->nullable();
            $table->string('target_category_slug', 80)->nullable()->index();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable()->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('affiliate_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_campaign_id')->constrained('affiliate_campaigns')->cascadeOnDelete();
            $table->string('placement_zone', 60)->index(); // homepage | category_page | tool_page | blog_article | sidebar | footer
            $table->unsignedInteger('priority')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('affiliate_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_campaign_id')->constrained('affiliate_campaigns')->cascadeOnDelete();
            $table->foreignId('affiliate_placement_id')->nullable()->constrained('affiliate_placements')->nullOnDelete();
            $table->string('source_path', 255)->nullable();
            $table->string('ip_hash', 64);
            $table->string('user_agent_hash', 64);
            $table->timestamp('clicked_at')->useCurrent()->index();
        });

        Schema::create('ad_placements', function (Blueprint $table) {
            $table->id();
            $table->string('slot_key', 80)->unique();
            $table->string('label', 120);
            $table->string('page_zone', 60); // homepage_below_fold | tool_editorial | blog_mid | sidebar | footer
            $table->string('adsense_slot_id', 60)->nullable();
            $table->string('format', 40)->default('responsive');
            $table->boolean('is_enabled')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type', 80)->index(); // auth | rbac | preset_publish | payment | security_alert
            $table->string('subject_type', 120)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('description', 255);
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('email', 190);
            $table->string('subject', 200);
            $table->string('category', 60)->default('general'); // exam_preset | payment | tool_issue | privacy | general
            $table->string('priority', 20)->default('normal');
            $table->string('status', 30)->default('open')->index(); // open | in_progress | resolved | closed
            $table->text('message');
            $table->text('admin_reply')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('ad_placements');
        Schema::dropIfExists('affiliate_clicks');
        Schema::dropIfExists('affiliate_placements');
        Schema::dropIfExists('affiliate_campaigns');
        Schema::dropIfExists('affiliates');
    }
};
