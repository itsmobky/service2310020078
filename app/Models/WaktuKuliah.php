<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaktuKuliah extends Model
{
    use HasFactory;

    protected $table = 'waktu_kuliahs';

    protected $fillable = [
        'hari',
        'id_waktu',
        'ruang',
        // ini field barunnya
        'kode_pupuk',
        'nama_pupuk',
        'jumlah',
    ];
}
