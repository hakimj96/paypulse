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
        Schema::create('alert_channels', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['email', 'slack', 'telegram', 'webhook', 'sms', 'discord', 'pagerduty', 'opsgenie']);
            $table->text('config'); // Encrypted, not actual JSON
            $table->boolean('is_active')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->unsignedInteger('failure_count')->default(0);
            $table->timestamps();

            $table->index('organization_id');
        });

        Schema::create('alert_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->json('conditions');
            $table->json('escalation_rules')->nullable();
            $table->unsignedInteger('cooldown_minutes')->default(5);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index('organization_id');
        });

        Schema::create('alert_policy_channels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alert_policy_id')->constrained('alert_policies')->cascadeOnDelete();
            $table->foreignId('alert_channel_id')->constrained('alert_channels')->cascadeOnDelete();
            $table->unsignedInteger('delay_minutes')->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['alert_policy_id', 'alert_channel_id']);
        });

        Schema::create('monitor_alert_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monitor_id')->constrained('monitors')->cascadeOnDelete();
            $table->foreignId('alert_policy_id')->constrained('alert_policies')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['monitor_id', 'alert_policy_id']);
        });

        Schema::create('alert_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained('incidents')->cascadeOnDelete();
            $table->foreignId('alert_channel_id')->constrained('alert_channels')->cascadeOnDelete();
            $table->enum('alert_type', ['down', 'up', 'degraded', 'recovered', 'reminder']);
            $table->enum('status', ['pending', 'sent', 'delivered', 'failed'])->default('pending');
            $table->text('message_preview')->nullable();
            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->text('error_message')->nullable();
            $table->unsignedInteger('retry_count')->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->index('incident_id');
            $table->index('alert_channel_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alert_history');
        Schema::dropIfExists('monitor_alert_policies');
        Schema::dropIfExists('alert_policy_channels');
        Schema::dropIfExists('alert_policies');
        Schema::dropIfExists('alert_channels');
    }
};
