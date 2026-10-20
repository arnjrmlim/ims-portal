<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('tickets')) {
            Schema::create('tickets', function (Blueprint $table) {
                $table->id();
                $table->string('ticket_number', 20)->unique()->comment('IT-YYYY-NNNNNN');
                $table->string('employee_name', 160);
                $table->string('department', 120);
                $table->string('contact', 80)->default('')->comment('employee email address');
                $table->string('computer_name', 120)->default('Unknown Device');
                $table->enum('category', ['Hardware', 'Software', 'Network', 'Printer', 'Email', 'Account', 'Other']);
                $table->enum('priority', ['Low', 'Normal', 'High', 'Critical'])->default('Normal');
                $table->text('description');
                $table->string('screenshot_path', 500)->nullable()->default(null)->comment('relative path inside /uploads/');
                $table->enum('status', ['Pending', 'In Progress', 'Waiting for User', 'Resolved', 'Closed', 'Cancelled'])->default('Pending');
                $table->string('assigned_technician', 160)->nullable()->default(null);
                $table->text('admin_notes')->nullable()->default(null);
                $table->json('launch_params')->nullable()->default(null)->comment('GPO launcher query params');
                $table->datetime('created_at')->useCurrent();
                $table->datetime('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->datetime('resolved_at')->nullable()->default(null);

                $table->index(['status', 'created_at'], 'idx_status_created');
                $table->index('priority', 'idx_priority');
                $table->index('department', 'idx_department');
                $table->index('category', 'idx_category');
                $table->index('computer_name', 'idx_computer_name');
                $table->index('assigned_technician', 'idx_assigned');

                // Fulltext index only for MySQL
                if (DB::getDriverName() === 'mysql') {
                    $table->fullText(['employee_name', 'department', 'computer_name', 'description'], 'ft_search');
                }
            });

            // Counter table used for atomic ticket number generation
            Schema::create('ticket_number_seq', function (Blueprint $table) {
                $table->unsignedSmallInteger('year')->primary();
                $table->unsignedInteger('seq')->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_number_seq');
        Schema::dropIfExists('tickets');
    }
};
