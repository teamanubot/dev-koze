<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedback';

    protected $fillable = [
        'pelaporan_id',
        'pengirim', // nama pengirim, bisa diisi dengan nama akun atau admin
        'tipe_pengirim',
        'pesan',
    ];

    public function pelaporan()
    {
        return $this->belongsTo(Pelaporan::class);
    }   

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
