@component('mail::message')
# Invoice Penyewaan Kost

Halo **{{ $akun->name }}**,

Terima kasih telah melakukan pembayaran untuk penyewaan kost **"{{ $unit->nama_unit }}"**  
dengan kamar **{{ $kamar->no_kamar }}**. Pembayaran Anda telah berhasil diproses.

**Detail Transaksi:**

- **Order ID:** {{ $transaction->midtrans_order_id }}
- **ID Transaksi Midtrans:** {{ $transaction->midtrans_transaction_id }}
- **Nama Unit:** {{ $unit->nama_unit }}
- **Nomor Kamar:** {{ $kamar->no_kamar }}
- **Harga:** Rp {{ number_format($transaction->amount, 0, ',', '.') }}
- **Mata Uang:** {{ $transaction->currency }}
- **Metode Pembayaran:** {{ $transaction->payment_method ?? '-' }}
- **Status Transaksi:** {{ ucfirst($transaction->transaction_status) }}
- **Waktu Transaksi:** {{ \Carbon\Carbon::parse($transaction->transaction_time)->format('d F Y H:i:s') }}
@if($transaction->settlement_time)
- **Waktu Settlement:** {{ \Carbon\Carbon::parse($transaction->settlement_time)->format('d F Y H:i:s') }}
@endif
@if($transaction->expiry_time)
- **Batas Pembayaran:** {{ \Carbon\Carbon::parse($transaction->expiry_time)->format('d F Y H:i:s') }}
@endif

@component('mail::button', ['url' => url('/')])
Koze Kost Management
@endcomponent

Terima kasih,  
{{ config('app.name') }}
@endcomponent
