<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancion extends Model
{
    protected $fillable = ['nombre', 'cantante_id', 'duracion', 'activo'];
    
    public function cantante()
    {
        return $this->belongsTo(Cantante::class);
    }
}