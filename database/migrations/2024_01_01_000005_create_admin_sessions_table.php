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
        if (!Schema::hasTable('admin_sessions')) {
            Schema::create('admin_sessions', function (Blueprint $table) {
                $table->string('session_id', 128)->primary();
                $table->unsignedInteger('user_id');
                $table->string('ip', 45)->default('');
                $table->string('user_agent', 300)->default('');
                $table->datetime('created_at')->useCurrent();
                $table->datetime('expires_at');

                $table->index('user_id', 'idx_sess_user');
                $table->foreign('user_id')->references('id')->on('admin_users')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_sessions');
    }
};
