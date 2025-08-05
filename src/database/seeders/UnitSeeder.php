<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;
use App\Models\Pemilik;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $pemilik = Pemilik::first();

        Unit::create([
            'pemilik_id' => $pemilik->id,
            'image' => 'unit1.jpg',
            'nama_unit' => 'Unit Pertama',
            'deskripsi' => 'Unit pertama dengan fasilitas lengkap.',
            'alamat' => 'Jl. Mawar No. 1, Bandung',
            'status' => 'tersedia',
        ]);
    }
}
