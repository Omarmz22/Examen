<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cantante extends Model
{
    protected $fillable = ['nombre_artistico', 'fecha_nacimiento', 'activo'];
    
    public function canciones()
    {
        return $this->hasMany(Cancion::class);
    }
}