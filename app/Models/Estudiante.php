<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';

    protected $fillable = [
        'dni',
        'nombres',
        'apellidos',
        'fecha_nacimiento',
        'apoderado',
        'telefono',
    ];
    public function matriculas()
{
    return $this->hasMany(Matricula::class, 'estudiante_id');
}
}