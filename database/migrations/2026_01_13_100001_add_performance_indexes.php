<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * These indexes are designed to optimize common query patterns in the application:
     * - Dashboard statistics queries
     * - Monitor listing with status filtering
     * - Incident queries by monitor and status
     * - Recent checks for response time graphs
     */
    public function up(): void
    {
        // Optimize monitor queries filtered by organization and status
        Schema::table('monitors', function (Blueprint $table) {
            $table->index(['organization_id', 'last_status'], 'idx_monitors_org_status');
            $table->index(['organization_id', 'is_active', 'is_paused'], 'idx_monitors_org_active');
            $table->index(['organization_id', 'created_at'], 'idx_monitors_org_created');
        });

        // Optimize incident queries by monitor_id and status for quick lookups
        Schema::table('incidents', function (Blueprint $table) {
            $table->index(['monitor_id', 'status'], 'idx_incidents_monitor_status');
            $table->index(['monitor_id', 'started_at'], 'idx_incidents_monitor_started');
            $table->index(['status', 'started_at'], 'idx_incidents_status_started');
        });

        // Optimize monitor_checks for recent data retrieval (response time graphs)
        Schema::table('monitor_checks', function (Blueprint $table) {
            $table->index(['monitor_id', 'status', 'checked_at'], 'idx_checks_monitor_status_time');
            $table->index(['monitor_id', 'region', 'checked_at'], 'idx_checks_monitor_region_time');
        });

        // Optimize alert_history for pending alerts processing
        Schema::table('alert_history', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'idx_alert_history_status_created');
        });

        // Optimize daily_statistics for analytics queries
        Schema::table('daily_statistics', function (Blueprint $table) {
            $table->index(['monitor_id', 'date', 'uptime_percentage'], 'idx_daily_stats_uptime');
        });

        // Optimize user queries by organization
        Schema::table('users', function (Blueprint $table) {
            $table->index(['organization_id', 'created_at'], 'idx_users_org_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('monitors', function (Blueprint $table) {
            $table->dropIndex('idx_monitors_org_status');
            $table->dropIndex('idx_monitors_org_active');
            $table->dropIndex('idx_monitors_org_created');
        });

        Schema::table('incidents', function (Blueprint $table) {
            $table->dropIndex('idx_incidents_monitor_status');
            $table->dropIndex('idx_incidents_monitor_started');
            $table->dropIndex('idx_incidents_status_started');
        });

        Schema::table('monitor_checks', function (Blueprint $table) {
            $table->dropIndex('idx_checks_monitor_status_time');
            $table->dropIndex('idx_checks_monitor_region_time');
        });

        Schema::table('alert_history', function (Blueprint $table) {
            $table->dropIndex('idx_alert_history_status_created');
        });

        Schema::table('daily_statistics', function (Blueprint $table) {
            $table->dropIndex('idx_daily_stats_uptime');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_org_created');
        });
    }
};
