<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
   // app/Models/Kos.php
protected $fillable = ['nama_kos', 'harga', 'jarak', 'fasilitas', 'keamanan'];
}
