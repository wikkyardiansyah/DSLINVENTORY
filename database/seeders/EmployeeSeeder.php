<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        Employee::create([
            'nama' => 'Andi Saputra',
            'jabatan' => 'Teknisi Lighting',
            'nomor_hp' => '081234567890',
            'alamat' => 'Jl. Gatot Subroto No.123, Jakarta',
            'tanggal_masuk' => now()->subYears(2)->toDateString(),
        ]);

        Employee::create([
            'nama' => 'Siti Rahma',
            'jabatan' => 'Operator Console',
            'nomor_hp' => '081298765432',
            'alamat' => 'Jl. Sudirman No.456, Jakarta',
            'tanggal_masuk' => now()->subYear()->toDateString(),
        ]);

        Employee::create([
            'nama' => 'Budi Hartono',
            'jabatan' => 'Supervisor Inventaris',
            'nomor_hp' => '081345678901',
            'alamat' => 'Jl. Imam Bonjol No.789, Jakarta',
            'tanggal_masuk' => now()->subMonths(6)->toDateString(),
        ]);

        Employee::create([
            'nama' => 'Dewi Lestari',
            'jabatan' => 'Admin Gudang',
            'nomor_hp' => '081456789012',
            'alamat' => 'Jl. Merdeka No.321, Jakarta',
            'tanggal_masuk' => now()->subMonths(3)->toDateString(),
        ]);
    }
}
