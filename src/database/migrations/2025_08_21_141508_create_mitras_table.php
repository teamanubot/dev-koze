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
        Schema::create('mitras', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('kategori')->nullable();
            $table->string('kontak_person')->nullable();
            $table->string('nomor_telepon')->nullable();
            $table->string('email')->unique();
            $table->enum('status', ['aktif', 'nonaktif', 'pending'])->default('aktif');
            $table->text('alamat')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('password')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mitras');
    }
};
