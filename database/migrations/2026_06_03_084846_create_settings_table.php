<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed default values
        DB::table('settings')->insert([
            ['key' => 'nama_toko',    'value' => 'Velvet Suit',    'created_at' => now(), 'updated_at' => now()],
            ['key' => 'no_whatsapp', 'value' => '',                'created_at' => now(), 'updated_at' => now()],
            ['key' => 'alamat_toko', 'value' => '',                'created_at' => now(), 'updated_at' => now()],
            ['key' => 'warna_tema',  'value' => '#C9A84C',         'created_at' => now(), 'updated_at' => now()],
            ['key' => 'logo',        'value' => '',                'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};