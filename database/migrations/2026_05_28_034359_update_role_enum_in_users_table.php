<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Tambah 'owner' ke ENUM dulu (jangan hapus 'super_admin' dulu)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('super_admin', 'owner', 'admin', 'cs') NOT NULL DEFAULT 'cs'");

        // Step 2: Baru update datanya
        DB::statement("UPDATE users SET role = 'owner' WHERE role = 'super_admin'");

        // Step 3: Sekarang baru hapus 'super_admin' dari ENUM
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('owner', 'admin', 'cs') NOT NULL DEFAULT 'cs'");
    }

    public function down(): void
    {
        // Step 1: Tambah 'super_admin' balik dulu sebelum update
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('owner', 'super_admin', 'admin', 'cs') NOT NULL DEFAULT 'cs'");

        // Step 2: Kembalikan data
        DB::statement("UPDATE users SET role = 'super_admin' WHERE role = 'owner'");

        // Step 3: Hapus 'owner' dari ENUM
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('super_admin', 'admin', 'cs') NOT NULL DEFAULT 'cs'");
    }
};