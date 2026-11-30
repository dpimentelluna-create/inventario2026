<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class EquiposExport implements WithMultipleSheets
{
    protected Collection $equipos;

    protected ?ObservacionesExcelEquipos $observaciones = null;

    public function __construct(Collection $equipos)
    {
        $this->equipos = $equipos;
    }

    public function sheets(): array
    {
        // Reglas de OBSERVACIONES (baja / préstamo) calculadas una sola vez
        // y compartidas por todas las hojas para que sean consistentes.
        // Laravel Excel puede invocar sheets() más de una vez: se reutiliza la instancia.
        $observaciones = $this->observaciones ??= new ObservacionesExcelEquipos($this->equipos);

        return [
            new InventarioCompletoSheet($this->equipos, $observaciones),
            new EquiposCompletoSheet($this->equipos, $observaciones),
            new EquiposInformacionGeneralSheet($this->equipos, $observaciones),
            new EquiposDetallesSheet($this->equipos),
            new EquiposAccesoriosSheet($this->equipos, $observaciones),
        ];
    }
}