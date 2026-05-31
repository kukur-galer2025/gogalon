<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('menu');           // sales, costs, assets, supplies, auth
            $table->string('action');         // tambah, edit, hapus, login, logout
            $table->text('description');      // human-readable description
            $table->json('before')->nullable(); // data sebelum perubahan
            $table->json('after')->nullable();  // data setelah perubahan
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('histories');
    }
};
