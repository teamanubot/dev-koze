<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pemilik extends Authenticatable
{
    use Notifiable, HasFactory;

    protected $table = 'pemiliks';
    protected $guard = 'pemilik';

    protected $fillable = [
        'name',
        'nik',
        'nomor',
        'alamat',
        'email',
        'image',
        'agama',
        'tempat_lahir',
        'tanggal_lahir',
        'bank',
        'norek',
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

    public function getFilamentName(): string
    {
        return $this->nama ?? $this->email; // atau field lain yang kamu punya
    }
}
