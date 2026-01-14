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
        Schema::create('monitors', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['http', 'tcp', 'ping', 'dns', 'ssl'])->default('http');
            $table->string('url', 2048);
            $table->enum('method', ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'])->default('GET');
            $table->json('headers')->nullable();
            $table->text('body')->nullable();
            $table->enum('body_type', ['none', 'json', 'form', 'raw'])->default('none');
            $table->unsignedInteger('timeout_seconds')->default(30);
            $table->unsignedInteger('check_interval_seconds')->default(300);
            $table->json('regions')->default('["my"]');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_paused')->default(false);
            $table->boolean('verify_ssl')->default(true);
            $table->boolean('follow_redirects')->default(true);
            $table->unsignedInteger('max_redirects')->default(5);
            $table->json('expected_status_codes')->default('[200, 201, 204]');
            $table->enum('auth_type', ['none', 'basic', 'bearer', 'api_key'])->default('none');
            $table->text('auth_config')->nullable(); // Encrypted, not actual JSON
            $table->timestamp('last_checked_at')->nullable();
            $table->enum('last_status', ['unknown', 'up', 'down', 'degraded'])->default('unknown');
            $table->unsignedInteger('last_response_time_ms')->nullable();
            $table->unsignedInteger('last_status_code')->nullable();
            $table->decimal('uptime_24h', 5, 2)->nullable();
            $table->decimal('uptime_7d', 5, 2)->nullable();
            $table->decimal('uptime_30d', 5, 2)->nullable();
            $table->json('tags')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'is_paused']);
            $table->index(['last_status']);
            $table->index(['last_checked_at', 'check_interval_seconds']);
        });

        Schema::create('monitor_assertions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monitor_id')->constrained('monitors')->cascadeOnDelete();
            $table->enum('type', ['status_code', 'response_time', 'header', 'body_contains', 'body_json', 'body_regex']);
            $table->enum('operator', ['equals', 'not_equals', 'contains', 'not_contains', 'greater_than', 'less_than', 'matches', 'exists']);
            $table->string('target')->nullable();
            $table->text('value');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->index('monitor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monitor_assertions');
        Schema::dropIfExists('monitors');
    }
};
