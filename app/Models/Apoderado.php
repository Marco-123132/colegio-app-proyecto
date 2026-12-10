<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apoderado extends Model
{
    protected $table = 'apoderados';

    protected $fillable = [
        'nombres',
        'apellidos',
        'telefono',
        'dni',
    ];
}