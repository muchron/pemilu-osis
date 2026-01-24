<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemilihan extends Model
{
    /** @use HasFactory<\Database\Factories\PemilihanFactory> */
    use HasFactory;

    protected $fillable = ['nisn', 'id_kandidat'];
    // protected $primaryKey = ['nisn', 'id_kandidat'];
    public $incrementing = false;

    protected $with = ['siswa', 'kandidat'];

    public function kandidat()
    {
        return $this->belongsTo(Kandidat::class, 'id_kandidat', 'id_kandidat');
    }
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nisn', 'nisn');
    }
}
