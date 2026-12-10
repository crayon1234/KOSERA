<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemilik_id')->constrained('pemilik_kos')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->string('slug', 170)->unique();
            $table->text('alamat');
            $table->string('kota', 100);
            $table->unsignedInteger('harga');
            $table->enum('tipe', ['Putra', 'Putri', 'Campur']);
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedSmallInteger('total_ulasan')->default(0);
            $table->string('jarak', 100)->nullable();
            $table->string('luas_kamar', 30)->nullable();
            $table->boolean('tersedia')->default(true);
            $table->string('foto_utama', 500)->nullable();
            $table->enum('kategori_harga', ['murah', 'menengah', 'premium'])->default('menengah');
            $table->boolean('populer')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
