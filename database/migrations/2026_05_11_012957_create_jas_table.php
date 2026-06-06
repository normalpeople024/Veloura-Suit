<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jas', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->enum('ukuran', ['XS', 'S', 'M', 'L', 'XL', 'XXL']);
            $table->string('warna');
            $table->string('merk')->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_sewa', 10, 2);
            $table->enum('status', ['tersedia', 'dipinjam', 'laundry', 'maintenance', 'rusak'])->default('tersedia');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jas');
    }
};