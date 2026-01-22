<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    /** @use HasFactory<\Database\Factories\SiswaFactory> */
    use HasFactory;

    protected $fillable = ['nama', 'nisn', 'password'];
    protected $casts = [
        'password' => 'hashed',
    ];

    protected $primaryKey = 'nisn';
    public $incrementing = false;
    protected $keyType = 'int';
    public function pemilihan()
    {
        return $this->hasOne(Pemilihan::class, 'nisn', 'nisn');
    }
}
