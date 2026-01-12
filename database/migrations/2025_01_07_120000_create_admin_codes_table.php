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
        Schema::create('admin_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Kode unik
            $table->unsignedBigInteger('created_by')->nullable(); // Admin yang membuat
            $table->timestamp('expires_at'); // Kapan kode berakhir
            $table->timestamp('used_at')->nullable(); // Kapan kode dipakai
            $table->string('used_by')->nullable(); // Email yang pakai kode
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_codes');
    }
};
