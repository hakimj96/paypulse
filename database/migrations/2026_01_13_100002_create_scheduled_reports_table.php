<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scheduled_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->enum('frequency', ['daily', 'weekly', 'monthly']);
            $table->string('day_of_week')->nullable(); // For weekly: 'monday', 'tuesday', etc.
            $table->unsignedTinyInteger('day_of_month')->nullable(); // For monthly: 1-28
            $table->time('time_of_day')->default('09:00:00'); // When to send
            $table->string('timezone')->default('UTC');
            $table->json('report_type'); // ['uptime', 'incidents', 'response_time', 'all']
            $table->json('monitor_ids')->nullable(); // Null means all monitors
            $table->json('recipients'); // Array of email addresses
            $table->enum('format', ['pdf', 'csv', 'html'])->default('pdf');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_sent_at')->nullable();
            $table->timestamp('next_scheduled_at')->nullable();
            $table->timestamps();

            $table->index(['organization_id', 'is_active']);
            $table->index('next_scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduled_reports');
    }
};
