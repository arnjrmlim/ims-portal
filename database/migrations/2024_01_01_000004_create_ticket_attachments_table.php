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
        if (!Schema::hasTable('ticket_attachments')) {
            Schema::create('ticket_attachments', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('ticket_id');
                $table->string('filename', 260)->comment('stored filename on disk');
                $table->string('original', 260)->comment('original upload filename');
                $table->string('mime_type', 80);
                $table->unsignedInteger('size_bytes')->default(0);
                $table->string('path', 500)->comment('relative to /uploads/');
                $table->string('uploaded_by', 160)->default('Employee');
                $table->datetime('uploaded_at')->useCurrent();

                $table->index('ticket_id', 'idx_att_ticket');
                $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_attachments');
    }
};
