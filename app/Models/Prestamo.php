<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prestamo extends Model
{
    protected $table = 'prestamos';
    protected $perPage = 20;

    protected $fillable = [
        'docente_id',
        'cargo',
        'fecha',
        'fecha_fin',
        'hora_inicio',
        'hora_fin',
        'estado',
        'observacion',
    ];

    protected $casts = [
        'fecha' => 'date',
        'fecha_fin' => 'date',
    ];

    /**
     * Docente que recibe el préstamo
     */
    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'docente_id');
    }

    /**
     * Equipos incluidos en el préstamo
     */
    public function prestamoEquipos(): HasMany
    {
        return $this->hasMany(PrestamoEquipo::class, 'prestamo_id');
    }
}