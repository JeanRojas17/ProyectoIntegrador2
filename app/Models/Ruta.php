<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruta extends Model
{
    use HasFactory;

    protected $table = 'rutas';

    protected $fillable = [
        'origen',
        'destino',
        'distancia_km',
        'tiempo_estimado_horas',
    ];

    public function envios(): HasMany
    {
        return $this->hasMany(Envio::class);
    }

    protected function origen(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => mb_strtoupper($value),
        );
    }

    protected function destino(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => mb_strtoupper($value),
        );
    }
}
