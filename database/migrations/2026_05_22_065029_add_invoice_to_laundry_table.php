<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laundry', function (Blueprint $table) {
            $table->string('no_invoice_laundry')->nullable()->unique()->after('jas_id');
        });
    }

    public function down(): void
    {
        Schema::table('laundry', function (Blueprint $table) {
            $table->dropColumn('no_invoice_laundry');
        });
    }
};