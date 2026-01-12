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
        Schema::table('users', function (Blueprint $table) {
            // Add columns if they don't exist
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['siswa', 'instruktur', 'admin'])->default('siswa');
            }
            
            if (!Schema::hasColumn('users', 'nis')) {
                $table->string('nis')->nullable()->unique();
            }
            
            if (!Schema::hasColumn('users', 'class')) {
                $table->string('class')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'nip')) {
                $table->string('nip')->nullable()->unique();
            }
            
            if (!Schema::hasColumn('users', 'subject')) {
                $table->string('subject')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'employee_id')) {
                $table->string('employee_id')->nullable()->unique();
            }
            
            if (!Schema::hasColumn('users', 'activity_name')) {
                $table->string('activity_name')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'certification')) {
                $table->string('certification')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'identity_number')) {
                $table->string('identity_number')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumnIfExists('role');
            $table->dropColumnIfExists('nis');
            $table->dropColumnIfExists('class');
            $table->dropColumnIfExists('nip');
            $table->dropColumnIfExists('subject');
            $table->dropColumnIfExists('employee_id');
            $table->dropColumnIfExists('activity_name');
            $table->dropColumnIfExists('certification');
            $table->dropColumnIfExists('identity_number');
        });
    }
};
