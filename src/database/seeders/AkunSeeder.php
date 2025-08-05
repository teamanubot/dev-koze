<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Akun;
use Illuminate\Support\Facades\Hash;

class AkunSeeder extends Seeder
{
    public function run(): void
    {
        Akun::create([
            'nama' => 'Akun Satu',
            'nomor' => '1234567890',
            'agama' => 'Islam',
            'email' => 'akun1@example.com',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2000-01-01',
            'kontak_rekan' => '08123456789',
            'hubungan_rekan' => 'teman',
            'kendaraan' => 'punya',
            'plat_kendaraan' => 'B1234XYZ',
            'verifikasi_pemilik' => 'none',
            'password' => Hash::make('password'),
        ]);

        Akun::create([
            'nama' => 'Akun Dua',
            'nomor' => '9876543210',
            'agama' => 'Kristen',
            'email' => 'akun2@example.com',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1999-05-15',
            'kontak_rekan' => '08987654321',
            'hubungan_rekan' => 'orangtua',
            'kendaraan' => 'tidak punya',
            'plat_kendaraan' => null,
            'verifikasi_pemilik' => 'none',
            'password' => Hash::make('password'),
        ]);
    }
}
