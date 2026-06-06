<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laundry', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel jas
            $table->foreignId('jas_id')
                ->constrained('jas')
                ->onDelete('cascade');

            // Relasi ke tabel transaksis
            $table->foreignId('transaksi_id')
                ->nullable()
                ->constrained('transaksi')
                ->nullOnDelete();

            // Relasi ke tabel users
            $table->foreignId('masuk_oleh')
                ->constrained('users')
                ->onDelete('cascade');

            // Data laundry
            $table->date('tanggal_masuk');
            $table->date('estimasi_selesai');
            $table->date('tanggal_selesai')->nullable();

            // Status laundry
            $table->enum('status', [
                'proses',
                'selesai',
                'diambil'
            ])->default('proses');

            $table->string('nama_laundry')->nullable();
            $table->decimal('biaya', 10, 2)->default(0);
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laundry');
    }
};