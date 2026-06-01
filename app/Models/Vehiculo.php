<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $fillable = ['modelo', 'anio', 'precio', 'kilometraje', 'foto', 'marca_id'];

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }
}
