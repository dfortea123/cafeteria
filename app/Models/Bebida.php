<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bebida extends Model
{
    // No hace falta $table: Bebida -> bebidas sigue la convención.

    protected $fillable = ['nombre', 'categoria', 'precio', 'tamano_ml', 'disponible'];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'disponible' => 'boolean',
        ];
    }
}