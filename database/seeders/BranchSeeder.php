<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        // ── Buat Cabang ──
        $jogja = Branch::firstOrCreate(
            ['kode' => 'VLR-JOG'],
            [
                'nama'      => 'Veloura Jogja',
                'alamat'    => 'Jl. Malioboro No. 1, Yogyakarta',
                'telepon'   => '0274-123456',
                'email'     => 'jogja@veloura.id',
                'is_active' => true,
            ]
        );

        $solo = Branch::firstOrCreate(
            ['kode' => 'VLR-SOL'],
            [
                'nama'      => 'Veloura Solo',
                'alamat'    => 'Jl. Slamet Riyadi No. 10, Solo',
                'telepon'   => '0271-654321',
                'email'     => 'solo@veloura.id',
                'is_active' => true,
            ]
        );

        $palembang = Branch::firstOrCreate(
            ['kode' => 'VLR-PLM'],
            [
                'nama'      => 'Veloura Palembang',
                'alamat'    => 'Jl. Sudirman No. 1, Palembang, Sumatera Selatan',
                'telepon'   => '0711-123456',
                'email'     => 'palembang@veloura.id',
                'is_active' => true,
            ]
        );

        $jakarta = Branch::firstOrCreate(
            ['kode' => 'VLR-JKT'],
            [
                'nama'      => 'Veloura Jakarta',
                'alamat'    => 'Jl. Thamrin No. 10, Jakarta Pusat, DKI Jakarta',
                'telepon'   => '021-654321',
                'email'     => 'jakarta@veloura.id',
                'is_active' => true,
            ]
        );

        // ── Owner (akses semua cabang, branch_id = null) ──
        User::firstOrCreate(
            ['email' => 'owner@veloura.id'],
            [
                'name'      => 'Owner',
                'password'  => Hash::make('password'),
                'role'      => 'owner',
                'branch_id' => null,
                'is_active' => true,
            ]
        );

        // ── Admin & CS Jogja ──
        User::firstOrCreate(
            ['email' => 'admin.jogja@veloura.id'],
            [
                'name'      => 'Admin Jogja',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'branch_id' => $jogja->id,
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'cs.jogja@veloura.id'],
            [
                'name'      => 'CS Jogja',
                'password'  => Hash::make('password'),
                'role'      => 'cs',
                'branch_id' => $jogja->id,
                'is_active' => true,
            ]
        );

        // ── Admin & CS Solo ──
        User::firstOrCreate(
            ['email' => 'admin.solo@veloura.id'],
            [
                'name'      => 'Admin Solo',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'branch_id' => $solo->id,
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'cs.solo@veloura.id'],
            [
                'name'      => 'CS Solo',
                'password'  => Hash::make('password'),
                'role'      => 'cs',
                'branch_id' => $solo->id,
                'is_active' => true,
            ]
        );

        // ── Admin & CS Palembang ──
        User::firstOrCreate(
            ['email' => 'admin.palembang@veloura.id'],
            [
                'name'      => 'Admin Palembang',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'branch_id' => $palembang->id,
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'cs.palembang@veloura.id'],
            [
                'name'      => 'CS Palembang',
                'password'  => Hash::make('password'),
                'role'      => 'cs',
                'branch_id' => $palembang->id,
                'is_active' => true,
            ]
        );

        // ── Admin & CS Jakarta ──
        User::firstOrCreate(
            ['email' => 'admin.jakarta@veloura.id'],
            [
                'name'      => 'Admin Jakarta',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'branch_id' => $jakarta->id,
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'cs.jakarta@veloura.id'],
            [
                'name'      => 'CS Jakarta',
                'password'  => Hash::make('password'),
                'role'      => 'cs',
                'branch_id' => $jakarta->id,
                'is_active' => true,
            ]
        );
    }
}