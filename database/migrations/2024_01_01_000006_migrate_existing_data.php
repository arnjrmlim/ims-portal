<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if admin_users table exists from legacy system
        if (Schema::hasTable('admin_users')) {
            // Ensure columns match new schema
            if (!Schema::hasColumn('admin_users', 'password_hash')) {
                Schema::table('admin_users', function (Blueprint $table) {
                    $table->string('password_hash')->after('username');
                });
            }
            if (!Schema::hasColumn('admin_users', 'password_salt')) {
                Schema::table('admin_users', function (Blueprint $table) {
                    $table->string('password_salt', 64)->default('')->after('password_hash');
                });
            }
        }

        // Check if tickets table exists from legacy system
        if (Schema::hasTable('tickets')) {
            // Ensure columns match new schema
            if (!Schema::hasColumn('tickets', 'launch_params')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->json('launch_params')->nullable()->default(null)->after('admin_notes');
                });
            }
            if (!Schema::hasColumn('tickets', 'resolved_at')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->datetime('resolved_at')->nullable()->default(null)->after('updated_at');
                });
            }
        }

        // Check if ticket_logs table exists from legacy system
        if (Schema::hasTable('ticket_logs')) {
            // Ensure foreign key exists
            $hasForeignKey = collect(DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'ticket_logs' AND CONSTRAINT_NAME = 'fk_log_ticket'"))->isNotEmpty();

            if (!$hasForeignKey) {
                Schema::table('ticket_logs', function (Blueprint $table) {
                    $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
                });
            }
        }

        // Check if ticket_attachments table exists from legacy system
        if (Schema::hasTable('ticket_attachments')) {
            // Ensure foreign key exists
            $hasForeignKey = collect(DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'ticket_attachments' AND CONSTRAINT_NAME = 'fk_att_ticket'"))->isNotEmpty();

            if (!$hasForeignKey) {
                Schema::table('ticket_attachments', function (Blueprint $table) {
                    $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
                });
            }
        }

        // Check if admin_sessions table exists from legacy system
        if (Schema::hasTable('admin_sessions')) {
            // Ensure foreign key exists
            $hasForeignKey = collect(DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'admin_sessions' AND CONSTRAINT_NAME = 'fk_sess_user'"))->isNotEmpty();

            if (!$hasForeignKey) {
                Schema::table('admin_sessions', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('admin_users')->onDelete('cascade');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is meant to update existing tables, so we don't reverse
        // In production, you would have a proper rollback strategy
    }
};
