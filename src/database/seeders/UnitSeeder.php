<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        // Taruh file di storage/app/units.csv
        $path = storage_path('app/units.csv');

        $file = new \SplFileObject($path);
        $file->setFlags(\SplFileObject::READ_CSV | \SplFileObject::SKIP_EMPTY);
        $file->setCsvControl(','); // ganti jika delimiter berbeda

        $header = null;
        $units  = [];
        $baris  = 0;

        while (!$file->eof()) {
            $row = $file->fgetcsv();

            // Baris kosong / end-of-file
            if ($row === false || $row === [null] || $row === null) {
                continue;
            }

            // Trim setiap kolom
            $row = array_map(function ($v) {
                return is_string($v) ? trim($v) : $v;
            }, $row);

            // Header
            if ($header === null) {
                if (isset($row[0])) {
                    // strip BOM di kolom pertama
                    $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
                }
                $header = array_map(fn($h) => strtolower($h), $row);
                continue;
            }

            // Lewati baris kosong total
            if (count(array_filter($row, fn($v) => $v !== null && $v !== '')) === 0) {
                continue;
            }

            // Lewati mismatch kolom
            if (count($row) !== count($header)) {
                $this->command->warn("Skip baris ke-" . ($baris + 1) . " karena jumlah kolom mismatch.");
                continue;
            }

            $data = array_combine($header, $row);
            $baris++;

            // Ambil pemilik_id dari kolom 'pemilik_id' atau 'id_owner'
            $pemilikIdRaw = $data['pemilik_id'] ?? ($data['id_owner'] ?? null);
            if ($pemilikIdRaw === '' || $pemilikIdRaw === null) {
                // Tanpa pemilik_id, kita skip agar FK aman
                $this->command->warn("Skip baris ke-{$baris}: pemilik_id kosong.");
                continue;
            }
            $pemilikId = (int)$pemilikIdRaw;

            // nama_unit
            $namaUnit = $data['nama_unit'] ?? ($data['nama_cluster'] ?? null);
            if (!$namaUnit || $namaUnit === '-') {
                $cluster = $data['nama_cluster'] ?? 'Unit Tanpa Nama';
                $namaUnit = "Unit {$cluster}";
            }

            // image
            $image = $data['image'] ?? null;
            if (!$image || $image === '-' || strtolower($image) === 'null') {
                $image = 'unit.jpg';
            }

            // deskripsi
            $deskripsi = $data['deskripsi'] ?? null;
            if (!$deskripsi || $deskripsi === '-' || strtolower($deskripsi) === 'null') {
                $deskripsi = "Unit {$namaUnit}";
            }

            // alamat
            $alamat = $data['alamat'] ?? null;
            if (!$alamat || $alamat === '-' || strtolower($alamat) === 'null') {
                $alamat = $data['nama_cluster'] ?? 'Alamat belum tersedia';
            }

            // status
            $statusRaw = $data['status'] ?? 'tersedia';
            $statusRaw = is_string($statusRaw) ? strtolower(trim($statusRaw)) : $statusRaw;

            if ($statusRaw === '1' || $statusRaw === 1) {
                $status = 'tersedia';
            } elseif ($statusRaw === '0' || $statusRaw === 0) {
                $status = 'tidak_tersedia';
            } elseif (in_array($statusRaw, ['tersedia', 'tidak_tersedia'], true)) {
                $status = $statusRaw;
            } else {
                // default jika nilainya selain 0/1/enum valid
                $status = 'tersedia';
            }

            // timestamps (opsional ambil dari CSV, kalau ada)
            $createdAt = $data['created_at'] ?? null;
            $updatedAt = $data['updated_at'] ?? null;

            $units[] = [
                'pemilik_id' => $pemilikId,
                'nama_unit'  => $namaUnit,
                'image'      => $image,
                'deskripsi'  => $deskripsi,
                'alamat'     => $alamat,
                'status'     => $status,
                'created_at' => $createdAt ?: Carbon::now(),
                'updated_at' => $updatedAt ?: Carbon::now(),
            ];
        }

        // Insert batch
        foreach (array_chunk($units, 500) as $batch) {
            DB::table('units')->insert($batch);
        }

        $this->command->info("Units ter-load: " . count($units));
    }
}