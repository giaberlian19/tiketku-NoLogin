<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class kereta extends Model
{
    use HasFactory;

    protected $table = 'kereta'; 

    protected $fillable = [
        'nama_kereta',
        'tujuan',
        'harga',
    ];

}
