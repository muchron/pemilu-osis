<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticable;
// Menggunakan Authenticable untuk autentikasi

class Siswa extends Authenticable //Ubah Model menjadi Authenticable
{
    /** @use HasFactory<\Database\Factories\SiswaFactory> */
    use HasFactory;

    protected $fillable = ['nama', 'nisn', 'password'];
    protected $casts = [
        'password' => 'hashed',
    ];

    protected $primaryKey = 'nisn';  // Set primary key ke nisn
    public $incrementing = false;
    protected $keyType = 'int';
    public function pemilihan()
    {
        return $this->hasOne(Pemilihan::class, 'nisn', 'nisn');
    }
}
