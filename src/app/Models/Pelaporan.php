<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pelaporan extends Model
{
    use HasFactory;

    protected $table = 'pelaporans';

    protected $fillable = [
        'penghuni_id',
        'penerima',
        'kategori',
        'status',
        'judul',
        'tanggal_pengaduan',
        'image',
        'pesan',
    ];

    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}