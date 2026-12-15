<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('kode')->unique();           // LP-001, dst
            $table->string('nama');                     // nama laporan
            $table->string('pelapor');
            $table->string('lokasi');
            $table->unsignedInteger('jumlah_bukti')->default(0);
            $table->string('kondisi')->default('baru'); // baru/diproses/selesai
            $table->string('prioritas')->default('normal');
            $table->boolean('is_sensitif')->default(false);
            $table->text('deskripsi');
            $table->dateTime('waktu_lapor')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};