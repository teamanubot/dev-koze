<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MitraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mitras')->insert([
            [
                'name' => 'Mitra 1',
                'kategori' => 'cafe',
                'kontak_person' => null,
                'nomor_telepon' => null,
                'email' => 'mitracafe1@gmail.com',
                'status' => 'aktif',
                'alamat' => null,
                'deskripsi' => null,
                'password' => Hash::make('password'), // bisa diganti
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mitra 2',
                'kategori' => 'laundry',
                'kontak_person' => null,
                'nomor_telepon' => null,
                'email' => 'mitracafe2@gmail.com',
                'status' => 'aktif',
                'alamat' => null,
                'deskripsi' => null,
                'password' => Hash::make('password'), // bisa diganti
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cafe Sumarecon',
                'kategori' => 'cafe',
                'kontak_person' => null,
                'nomor_telepon' => null,
                'email' => 'mitracafe3@gmail.com',
                'status' => 'aktif',
                'alamat' => null,   
                'deskripsi' => null,
                'password' => Hash::make('password'), // bisa diganti
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
