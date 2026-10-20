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
        if (!Schema::hasTable('ticket_logs')) {
            Schema::create('ticket_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('ticket_id');
                $table->string('action', 80);
                $table->string('old_status', 40)->nullable()->default(null);
                $table->string('new_status', 40)->nullable()->default(null);
                $table->string('admin', 160)->default('Employee');
                $table->text('notes')->nullable()->default(null);
                $table->datetime('created_at')->useCurrent();

                $table->index(['ticket_id', 'created_at'], 'idx_log_ticket');
                $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_logs');
    }
};
