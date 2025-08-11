<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penghuni extends Model
{
    use HasFactory;

    protected $table = 'penghunis';

    protected $fillable = [
        'akun_id',
        'unit_id',
        'kamar_id',
        'pemilik_id',
    ];

    public function akun()
    {
        return $this->belongsTo(Akun::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function pelaporans()
    {
        return $this->hasMany(Pelaporan::class);
    }

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class);
    }
}