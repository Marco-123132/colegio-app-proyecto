<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apoderado extends Model
{
    protected $fillable = ['nombres', 'apellidos', 'dni', 'telefono', 'email', 'parentesco'];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }
}