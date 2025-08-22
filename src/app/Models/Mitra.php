<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // jika mitra bisa login
use Illuminate\Notifications\Notifiable;

class Mitra extends Authenticatable // pakai Authenticatable kalau mau login
{
    use HasFactory, Notifiable;

    protected $table = 'mitras';

    protected $fillable = [
        'name',
        'kategori',
        'kontak_person',
        'nomor_telepon',
        'email',
        'status',
        'alamat',
        'deskripsi',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getFilamentName(): string
    {
        return $this->nama ?? $this->email; // atau field lain yang kamu punya
    }
}
