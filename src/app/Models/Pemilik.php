<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pemilik extends Authenticatable
{
    use Notifiable, HasFactory;

    protected $table = 'pemiliks';

    protected $fillable = [
        'nama',
        'nomor',
        'agama',
        'email',
        'tempat_lahir',
        'tanggal_lahir',
        'kontak_rekan',
        'hubungan_rekan',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function units()
    {
        return $this->hasMany(Unit::class);
    }

    public function kamars()
    {
        return $this->hasMany(Kamar::class);
    }
}