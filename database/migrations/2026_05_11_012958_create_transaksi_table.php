<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice')->unique();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('jas_id')->constrained('jas')->onDelete('cascade');
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');
            $table->date('tanggal_dikembalikan')->nullable();
            $table->integer('durasi_hari');
            $table->decimal('harga_per_hari', 10, 2);
            $table->decimal('total_harga', 10, 2);
            $table->decimal('denda', 10, 2)->default(0);
            $table->enum('status', ['menunggu_ambil', 'dipinjam', 'dikembalikan', 'dibatalkan'])->default('menunggu_ambil');
            $table->enum('status_pembayaran', ['lunas', 'belum_lunas', 'dp'])->default('lunas');
            $table->string('qr_code')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('cs_ambil_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('cs_kembali_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('waktu_ambil')->nullable();
            $table->timestamp('waktu_kembali')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};