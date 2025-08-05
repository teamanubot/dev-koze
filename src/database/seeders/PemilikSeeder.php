<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pemilik;
use Illuminate\Support\Facades\Hash;

class PemilikSeeder extends Seeder
{
    public function run(): void
    {
        Pemilik::create([
            'nama' => 'Pemilik Satu',
            'nomor' => '1234567890',
            'agama' => 'Islam',
            'email' => 'pemilik1@example.com',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1980-03-12',
            'kontak_rekan' => '0811223344',
            'hubungan_rekan' => 'saudara',
            'password' => Hash::make('password'),
        ]);
    }
}
