<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('status_pages', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug', 100)->unique();
            $table->string('custom_domain')->nullable();
            $table->string('logo_url', 500)->nullable();
            $table->string('favicon_url', 500)->nullable();
            $table->text('header_text')->nullable();
            $table->text('footer_text')->nullable();
            $table->text('custom_css')->nullable();
            $table->json('theme_config')->nullable();
            $table->boolean('is_public')->default(true);
            $table->string('password_hash')->nullable();
            $table->boolean('allow_subscriptions')->default(true);
            $table->boolean('show_uptime_history')->default(true);
            $table->unsignedInteger('history_days')->default(90);
            $table->timestamps();

            $table->index('organization_id');
        });

        Schema::create('status_page_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('status_page_id')->constrained('status_pages')->cascadeOnDelete();
            $table->foreignId('monitor_id')->nullable()->constrained('monitors')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('group_name')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('show_uptime')->default(true);
            $table->boolean('show_response_time')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->index('status_page_id');
            $table->index('monitor_id');
        });

        Schema::create('status_page_subscribers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('status_page_id')->constrained('status_pages')->cascadeOnDelete();
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('webhook_url', 2048)->nullable();
            $table->json('channels')->default('["email"]');
            $table->string('verification_token', 64)->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('status_page_id');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_page_subscribers');
        Schema::dropIfExists('status_page_components');
        Schema::dropIfExists('status_pages');
    }
};
