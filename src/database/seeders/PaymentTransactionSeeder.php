<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentTransaction;
use App\Models\Penghuni;
use Carbon\Carbon;

class PaymentTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $penghuni = Penghuni::first();

        if (!$penghuni) {
            $this->command->warn('Tidak ada data penghuni, seeder PaymentTransactionSeeder dilewati.');
            return;
        }

        PaymentTransaction::create([
            'penghuni_id' => $penghuni->id,
            'midtrans_order_id' => 'ORDER-' . strtoupper(uniqid()),
            'midtrans_transaction_id' => 'TRANS-' . strtoupper(uniqid()),
            'amount' => 1000000.00,
            'currency' => 'IDR',
            'payment_method' => 'bank_transfer',
            'transaction_status' => 'settlement',
            'transaction_time' => Carbon::now()->subDays(1),
            'settlement_time' => Carbon::now(),
            'expiry_time' => Carbon::now()->addDays(1),
            'raw_response' => json_encode([
                'status_code' => 200,
                'status_message' => 'Transaction settled',
                'transaction_id' => 'TRANS-' . strtoupper(uniqid()),
                'order_id' => 'ORDER-' . strtoupper(uniqid()),
                'gross_amount' => '1000000.00',
                'payment_type' => 'bank_transfer',
                'transaction_time' => Carbon::now()->toDateTimeString(),
                'transaction_status' => 'settlement'
            ]),
        ]);
    }
}
