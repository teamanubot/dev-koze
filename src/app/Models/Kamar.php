<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamars';

    protected $fillable = [
        'pemilik_id',
        'unit_id',
        'image',
        'no_kamar',
        'deskripsi',
        'harga',
        'status',
    ];

    protected $casts = [
        'image' => 'array',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class);
    }

    public function penghunis()
    {
        return $this->hasMany(Penghuni::class);
    }
}
