<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Akun extends Authenticatable
{
    use Notifiable, HasFactory;

    protected $table = 'akuns'; // nama tabel
    protected $guard = 'akun';  // guard kustom

    protected $fillable = [
        'name',
        'nomor',
        'agama',
        'email',
        'tempat_lahir',
        'tanggal_lahir',
        'kontak_rekan',
        'hubungan_rekan',
        'kendaraan',
        'plat_kendaraan',
        'verifikasi_pemilik',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function paymentTransactions()
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function penghunis()
    {
        return $this->hasMany(Penghuni::class);
    }   

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    public function getFilamentName(): string
    {
        return $this->nama   ?? $this->email; // atau field lain yang kamu punya
    }
}
