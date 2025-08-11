<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMidtrans extends Mailable
{
    use Queueable, SerializesModels;

    public $paymentTransaction;
    public $penghuni;
    public $akun;
    public $unit;
    public $kamar;

    public function __construct($paymentTransaction)
    {
        $this->paymentTransaction = $paymentTransaction;
        $this->penghuni = $paymentTransaction->penghuni;
        $this->akun = $this->penghuni->akun;
        $this->unit = $this->penghuni->unit;
        $this->kamar = $this->penghuni->kamar;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invoice Penyewaan Kost - ' . $this->unit->nama_unit
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.InvoiceMidtrans',
            with: [
                'transaction' => $this->paymentTransaction,
                'akun' => $this->akun,
                'unit' => $this->unit,
                'kamar' => $this->kamar,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
