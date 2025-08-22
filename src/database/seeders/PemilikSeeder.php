<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PemilikSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/pemiliks.csv');
        $rows = array_map('str_getcsv', file($path));
        $header = array_shift($rows);

        $pemiliks = [];
        foreach ($rows as $row) {
            $data = array_combine($header, $row);

            $pemiliks[] = [
                'name'          => $data['name'],
                'nomor'         => $data['nomor'],
                'alamat'        => $data['alamat'],
                'agama'         => $data['agama'],
                'email'         => $data['email'],
                'tempat_lahir'  => $data['tempat_lahir'],
                'bank'          => $data['bank'],
                'norek'         => $data['norek'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'nik'           => $data['nik'],
                'image'         => $data['image'],
                'password'      => Hash::make('password'),
            ];
        }

        foreach (array_chunk($pemiliks, 500) as $batch) {
            DB::table('pemiliks')->insert($batch);
        }
    }
}
