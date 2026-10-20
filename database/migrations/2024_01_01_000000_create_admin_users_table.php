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
        if (!Schema::hasTable('admin_users')) {
            Schema::create('admin_users', function (Blueprint $table) {
                $table->id();
                $table->string('username', 80)->unique();
                $table->string('password_hash');
                $table->string('password_salt', 64)->default('')->comment('legacy JS salt — empty for PHP bcrypt rows');
                $table->string('name', 160);
                $table->enum('role', ['Admin', 'Technician', 'Viewer'])->default('Admin');
                $table->boolean('is_active')->default(true);
                $table->datetime('created_at')->useCurrent();
                $table->datetime('updated_at')->useCurrent()->useCurrentOnUpdate();
            });

            // Default admin: username=admin  password=admin123
            // Hash generated with PHP password_hash('admin123', PASSWORD_BCRYPT)
            DB::table('admin_users')->insert([
                'username' => 'admin',
                'password_hash' => '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                'name' => 'IT Administrator',
                'role' => 'Admin',
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_users');
    }
};
