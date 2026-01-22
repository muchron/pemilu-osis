<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kandidat extends Model
{
    /** @use HasFactory<\Database\Factories\KandidatFactory> */
    use HasFactory;

    protected $fillable = ['nama', 'foto'];
    protected $primaryKey = 'id_kandidat';
    protected $keyType = 'int';

    public function pemilihan()
    {
        return $this->hasMany(Pemilihan::class, 'id_kandidat', 'id_kandidat');
    }
}
