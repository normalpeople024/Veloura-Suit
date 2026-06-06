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
        DB::statement("ALTER TABLE users MODIFY COLUMN role 
            ENUM('super_admin','admin','cs') NOT NULL DEFAULT 'cs'");

        // Ubah data lama jika role sebelumnya 'owner'
        DB::statement("UPDATE users SET role = 'super_admin' WHERE role = 'owner'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role 
            ENUM('admin','cs') NOT NULL DEFAULT 'cs'");
    }
};
