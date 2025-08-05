<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelaporan;
use App\Models\Penghuni;

class PelaporanSeeder extends Seeder
{
    public function run(): void
    {
        Pelaporan::create([
            'penghuni_id' => Penghuni::first()->id,
            'kategori' => 'kerusakan',
            'status' => 'menunggu',
            'judul' => 'AC Rusak',
            'tanggal_pengaduan' => now()->toDateString(),
            'image' => 'kerusakan_ac.jpg',
            'pesan' => 'AC di kamar tidak menyala sejak kemarin.',
        ]);
    }
}