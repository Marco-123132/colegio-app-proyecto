<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $fillable = ['estudiante_id', 'apoderado_id', 'grado', 'estado', 'fecha_matricula'];

    protected $casts = ['fecha_matricula' => 'date'];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function apoderado()
    {
        return $this->belongsTo(Apoderado::class);
    }
}