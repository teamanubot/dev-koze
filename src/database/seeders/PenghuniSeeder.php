<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penghuni;
use App\Models\Akun;
use App\Models\Unit;
use App\Models\Kamar;

class PenghuniSeeder extends Seeder
{
    public function run(): void
    {
        Penghuni::create([
            'akun_id' => Akun::first()->id,
            'unit_id' => Unit::first()->id,
            'kamar_id' => Kamar::first()->id,
            'pemilik_id' => Akun::first()->id,
        ]);
    }
}
