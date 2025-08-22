<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AkunSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/penghunis.csv');

        $file = new \SplFileObject($path);
        $file->setFlags(\SplFileObject::READ_CSV | \SplFileObject::SKIP_EMPTY);
        $file->setCsvControl(','); // ganti jika delimiter berbeda

        $header = null;
        $akuns  = [];
        $baris  = 0;
        $skipMismatch = 0;

        foreach ($file as $row) {
            // $row bisa bernilai [null] di akhir file, lewati
            if ($row === null || $row === [null] || $row === false) continue;

            // Trim semua kolom
            $row = array_map(function ($v) {
                return is_string($v) ? trim($v) : $v;
            }, $row);

            // Deteksi header
            if ($header === null) {
                // Strip BOM jika ada di kolom pertama
                if (isset($row[0])) {
                    $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
                }
                $header = $row;
                // normalisasi header ke lowercase
                $header = array_map(fn($h) => strtolower($h), $header);
                continue;
            }

            // Lewati baris kosong total
            if (count(array_filter($row, fn($v) => $v !== null && $v !== '')) === 0) continue;

            // Jika jumlah kolom mismatch, skip supaya ketahuan
            if (count($row) !== count($header)) {
                $skipMismatch++;
                continue;
            }

            $data = array_combine($header, $row);
            $baris++;

            // ---- Normalisasi & fallback nilai ----
            // Email
            $email = trim($data['email'] ?? '');
            if ($email === '' || $email === '-' || strtolower($email) === 'null') {
                $email = Str::slug($data['nama'] ?? 'unknown', '.') . '@gmail.com';
            }

            // Pastikan unik saat konflik
            static $emailSeen = [];
            $base = $email;
            $suffix = 1;
            while (isset($emailSeen[$email])) {
                $email = preg_replace('/(@.*)$/', '-' . $suffix . '$1', $base);
                $suffix++;
            }
            $emailSeen[$email] = true;

            // Nomor telp
            $nomorRaw = (string)($data['no_telp'] ?? '');
            $nomor = preg_replace('/[\s\-.]/', '', $nomorRaw);
            $nomor = preg_replace('/^\+62/', '0', $nomor);

            // Kendaraan
            $kendaraan = trim((string)($data['kendaraan'] ?? ''));
            if ($kendaraan === '' || $kendaraan === '-' || strtolower($kendaraan) === 'null') {
                $kendaraan = 'tidak memiliki';
            } else {
                $kendaraan = 'memiliki';
            }

            $akuns[] = [
                'name'           => $data['nama'] ?? null,
                'nomor'          => $nomor,
                'agama'          => isset($data['agama']) ? ucfirst(strtolower($data['agama'])) : null,
                'email'          => $email,
                'tempat_lahir'   => $data['tempat_lahir'] ?? null,
                'tanggal_lahir'  => $data['tanggal_lahir'] ?? null,
                'kontak_rekan'   => $data['kontak_darurat'] ?? null,
                // perbaiki key: sebelumnya kamu pakai 'hubungan_kontak_darurat' (benar),
                // jangan tertukar dengan 'hubungan_darurat'
                'hubungan_rekan' => $data['hubungan_kontak_darurat'] ?? null,
                'kendaraan'      => $kendaraan,
                'plat_kendaraan' => $data['kendaraan'] ?? null,
                'password'       => Hash::make('password'),
            ];
        }

        // (Opsional) Cek statistik di console
        $this->command->info("Baris terbaca (tanpa header): {$baris}");
        if ($skipMismatch > 0) {
            $this->command->warn("Baris DI-SKIP karena jumlah kolom mismatch: {$skipMismatch}");
        }

        // Hapus duplikat email jika memang dibutuhkan
        $beforeUnique = count($akuns);
        $akuns = collect($akuns)->unique('email')->values()->all();
        $afterUnique = count($akuns);

        $this->command->info("Sebelum unique(email): {$beforeUnique} | Sesudah: {$afterUnique} | Terhapus karena duplikat: " . ($beforeUnique - $afterUnique));

        foreach (array_chunk($akuns, 500) as $batch) {
            DB::table('akuns')->insert($batch);
        }
    }
}
