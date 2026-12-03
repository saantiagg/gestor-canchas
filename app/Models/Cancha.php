<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cancha extends Model
{
    protected $table = 'canchas';

    protected $fillable = ['nombre', 'tipo', 'precio_hora', 'estado'];

    protected function casts(): array
    {
        return [
            'precio_hora' => 'decimal:2',
            'estado' => 'boolean',
        ];
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }
}