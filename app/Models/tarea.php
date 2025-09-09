<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class tarea extends Model
{
    protected $table='tareas';
    public function proyectos(){
        return $this-> BelongsTo(proyecto::class);
    }


}
