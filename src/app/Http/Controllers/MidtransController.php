<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Snap;
use Midtrans\Config;
use App\Models\Kamar;
use App\Models\Unit;
use App\Models\Penghuni;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use App\Mail\InvoiceMidtrans;
use Illuminate\Support\Facades\Mail;

class MidtransController extends Controller
{
    public function form(Unit $unit, Kamar $kamar)
    {
        if (!Auth::guard('akun')->check()) {
            return redirect()->route('akun.login');
        }

        // Form pemesanan kamar
        return view('auth.platform-form-pemesanan', compact('unit', 'kamar'));
    }

    public function token(Request $request)
    {
        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $kamar = Kamar::findOrFail($request->kamar_id);
        $akun = Auth::guard('akun')->user();

        $orderId = 'MID-' . strtoupper(uniqid());

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $kamar->harga,
            ],
            'item_details' => [
                [
                    'id'       => 'kamar-' . $kamar->id,
                    'price'    => $kamar->harga,
                    'quantity' => 1,
                    'name'     => 'Sewa Kamar No. ' . $kamar->no_kamar . ' - ' . $kamar->unit->nama_unit,
                ]
            ],
            'customer_details' => [
                'first_name' => $akun->name ?? $request->name,
                'email'      => $akun->email ?? $request->email,
                'phone'      => $akun->nomor ?? $request->nomor,
            ]
        ];

        $snapToken = Snap::getSnapToken($params);

        return response()->json(['token' => $snapToken, 'order_id' => $orderId]);
    }

    public function handleSuccess(Request $request)
    {
        $akun = Auth::guard('akun')->user();
        if (!$akun) {
            return response()->json(['status' => 'error', 'message' => 'User tidak ditemukan'], 401);
        }

        $kamar = Kamar::findOrFail($request->kamar_id);

        // Cek apakah kamar masih tersedia
        if ($kamar->status !== 'tersedia') {
            return response()->json(['status' => 'error', 'message' => 'Kamar tidak tersedia'], 400);
        }

        // Update status kamar
        $kamar->status = 'tidak_tersedia';
        $kamar->save();

        // Proses Midtrans result
        $midtrans = is_array($request->midtrans_result)
            ? $request->midtrans_result
            : json_decode($request->midtrans_result, true);

        if (!$midtrans || !isset($midtrans['order_id'])) {
            return response()->json(['status' => 'error', 'message' => 'Data transaksi tidak valid'], 400);
        }

        try {
            // Buat penghuni
            $penghuni = Penghuni::create([
                'akun_id'    => $akun->id,
                'unit_id'    => $kamar->unit_id,
                'kamar_id'   => $kamar->id,
                'pemilik_id' => $kamar->pemilik_id,
            ]);

            // Simpan transaksi pembayaran
            $paymentTransaction = PaymentTransaction::create([
                'penghuni_id'             => $penghuni->id,
                'midtrans_order_id'       => $midtrans['order_id'] ?? null,
                'midtrans_transaction_id' => $midtrans['transaction_id'] ?? null,
                'amount'                  => $kamar->harga,
                'currency'                => 'IDR',
                'payment_method'          => $midtrans['payment_type'] ?? null,
                'transaction_status'      => $midtrans['transaction_status'] ?? 'settlement',
                'transaction_time'        => $midtrans['transaction_time'] ?? now(),
                'settlement_time'         => now(),
                'expiry_time'             => now()->addDays(1),
                'raw_response'            => json_encode($midtrans),
            ]);

            // Kirim email invoice
            Mail::to($akun->email)->send(new InvoiceMidtrans($paymentTransaction));
        } catch (\Exception $e) {
            Log::error('Gagal memproses transaksi: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
            ], 500);
        }

        return response()->json(['status' => 'success']);
    }
}
