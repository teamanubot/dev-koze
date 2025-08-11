<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feedback;
use App\Models\Pelaporan;
use App\Models\User;

class FeedbackSeeder extends Seeder
{
    public function run(): void
    {
        Feedback::create([
            'pelaporan_id' => Pelaporan::first()->id,
            'pengirim' => User::first()->name,
            'tipe_pengirim' => 'admin',
            'pesan' => 'done ya gaess',
        ]);
    }
}