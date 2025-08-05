<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kamar;
use App\Models\Unit;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        $unit = Unit::first();

        Kamar::create([
            'pemilik_id' => $unit->pemilik_id,
            'unit_id' => $unit->id,
            'image' => 'kamar1.jpg',
            'no_kamar' => 'A1',
            'deskripsi' => 'Kamar luas dengan jendela menghadap timur.',
            'harga' => 1000000,
            'status' => 'tidak_tersedia',
        ]);

        Kamar::create([
            'pemilik_id' => $unit->pemilik_id,
            'unit_id' => $unit->id,
            'image' => 'kamar2.jpg',
            'no_kamar' => 'A2',
            'deskripsi' => 'Kamar luas dengan jendela menghadap timur.',
            'harga' => 1000000,
            'status' => 'tersedia',
        ]);
    }
}