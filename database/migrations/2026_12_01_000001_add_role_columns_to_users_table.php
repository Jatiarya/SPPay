<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Siswa tidak wajib punya email; login memakai username (NIS).
            $table->string('email')->nullable()->change();
            $table->string('username', 50)->nullable()->unique();
            $table->string('role', 10)->default('siswa')->index();
            $table->boolean('is_active')->default(true);
            $table->boolean('must_change_password')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropIndex(['role']);
            $table->dropColumn(['username', 'role', 'is_active', 'must_change_password']);
        });
    }
};
