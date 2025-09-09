<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class proyecto extends Model
{
    protected $table='proyectos';

    public function usuarios(){
        return $this->belongsTo(User::class);
    }
    public function tareas(){
        return $this ->hasMany(tarea::class,);
    }
}
