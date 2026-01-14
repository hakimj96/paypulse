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
        Schema::create('monitor_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monitor_id')->constrained('monitors')->cascadeOnDelete();
            $table->string('region', 10)->default('my');
            $table->enum('status', ['up', 'down', 'degraded']);
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->unsignedInteger('dns_time_ms')->nullable();
            $table->unsignedInteger('connect_time_ms')->nullable();
            $table->unsignedInteger('tls_time_ms')->nullable();
            $table->unsignedInteger('ttfb_ms')->nullable();
            $table->unsignedInteger('download_time_ms')->nullable();
            $table->unsignedInteger('status_code')->nullable();
            $table->unsignedInteger('response_size_bytes')->nullable();
            $table->json('response_headers')->nullable();
            $table->text('response_body_preview')->nullable();
            $table->string('error_type', 50)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('ssl_expires_at')->nullable();
            $table->string('ssl_issuer')->nullable();
            $table->boolean('assertions_passed')->nullable();
            $table->json('assertions_results')->nullable();
            $table->timestamp('checked_at')->useCurrent();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['monitor_id', 'checked_at']);
            $table->index(['status', 'checked_at']);
            $table->index('checked_at');
        });

        Schema::create('monitor_metrics', function (Blueprint $table) {
            $table->foreignId('monitor_id')->constrained('monitors')->cascadeOnDelete();
            $table->string('region', 10)->default('my');
            $table->timestamp('checked_at')->useCurrent();
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->boolean('is_up');
            $table->unsignedInteger('status_code')->nullable();

            $table->primary(['monitor_id', 'region', 'checked_at']);
            $table->index('checked_at');
        });

        Schema::create('daily_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monitor_id')->constrained('monitors')->cascadeOnDelete();
            $table->date('date');
            $table->string('region', 10)->default('all');
            $table->unsignedInteger('total_checks')->default(0);
            $table->unsignedInteger('successful_checks')->default(0);
            $table->unsignedInteger('failed_checks')->default(0);
            $table->decimal('uptime_percentage', 5, 2)->default(0.00);
            $table->unsignedInteger('avg_response_time_ms')->nullable();
            $table->unsignedInteger('min_response_time_ms')->nullable();
            $table->unsignedInteger('max_response_time_ms')->nullable();
            $table->unsignedInteger('p50_response_time_ms')->nullable();
            $table->unsignedInteger('p95_response_time_ms')->nullable();
            $table->unsignedInteger('p99_response_time_ms')->nullable();
            $table->unsignedInteger('total_downtime_seconds')->default(0);
            $table->unsignedInteger('incidents_count')->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['monitor_id', 'date', 'region']);
            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_statistics');
        Schema::dropIfExists('monitor_metrics');
        Schema::dropIfExists('monitor_checks');
    }
};
