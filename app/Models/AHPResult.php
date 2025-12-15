<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AHPResult extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'a_h_p_results';

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'cr_value',
        'bobot_kriteria',
        'ranking_hasil',
        'calculated_at',
    ];

    // Casts: Laravel akan otomatis mengubah string JSON menjadi array PHP
    protected $casts = [
        'bobot_kriteria' => 'array',
        'ranking_hasil' => 'array',
    ];
}