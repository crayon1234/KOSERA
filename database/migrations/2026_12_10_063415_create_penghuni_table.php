<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penghuni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemilik_id')->constrained('pemilik_kos')->cascadeOnDelete();
            $table->string('nomor_kamar', 10);
            $table->string('nama', 100);
            $table->string('whatsapp', 15);
            $table->unsignedInteger('harga');
            $table->date('jatuh_tempo');
            $table->enum('status_bayar', ['lunas', 'nunggak'])->default('lunas');
            $table->date('tgl_masuk');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penghuni');
    }
};
