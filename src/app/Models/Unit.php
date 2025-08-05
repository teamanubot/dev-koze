<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Unit extends Model
{
    use HasFactory;

    protected $table = 'units';

    protected $fillable = [
        'pemilik_id',
        'image',
        'nama_unit',
        'deskripsi',
        'alamat',
        'status',
    ];

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class);
    }

    public function kamars()
    {
        return $this->hasMany(Kamar::class);
    }

    public function penghunis()
    {
        return $this->hasMany(Penghuni::class);
    }
}