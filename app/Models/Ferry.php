<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ferry extends Model
{
    use HasFactory;

    protected $table = 'ferry'; 

    protected $fillable = [
        'nama_ferry',
        'tujuan',
        'harga'
    ];
}
