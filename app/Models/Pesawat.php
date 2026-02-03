<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class pesawat extends Model
{
    use HasFactory;
    protected $table = 'pesawat';

    protected $fillable = [
        'nama_pesawat',
        'tujuan',
        'harga',
    ];
}
