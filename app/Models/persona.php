<?php

// app/Models/Persona.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Persona extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'dni',
        'telefono',
        'direccion',
        'avatar',
    ];

    // Define la relación inversa: una persona tiene un usuario
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}