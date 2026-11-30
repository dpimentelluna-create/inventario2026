<?php

namespace App\Exports;

use App\Models\AccesoriosEquipo;
use App\Models\PrestamoEquipo;
use Illuminate\Support\Collection;

/**
 * Reglas compartidas por las hojas del Excel de Equipos.
 *
 * - Prioridad de OBSERVACIONES del equipo:
 *     1) DADO DE BAJA                 (situacion_administrativa = DE_BAJA)
 *     2) PRESTADO EN 'UBICACIÓN'      (préstamo ACTIVO cuya observación general lo indica)
 *     3) Observaciones originales del equipo
 * - OBSERVACIONES del accesorio: DADO DE BAJA solo si figura en la tabla
 *   pivote baja_equipo_accesorios de una baja VIGENTE.
 * - Números de serie: se exportan sin transformar y como texto.
 *
 * Se construye una sola vez por exportación (EquiposExport) y se comparte
 * entre las hojas para no repetir consultas.
 */
class ObservacionesExcelEquipos
{
    public const DADO_DE_BAJA = 'DADO DE BAJA';

    /** @var array<int, true> IDs de accesorios incluidos en una baja vigente. */
    protected array $accesoriosDeBaja = [];

    /** @var array<int, string> equipo_id => "PRESTADO EN 'UBICACIÓN'". */
    protected array $prestamosPorEquipo = [];

    public function __construct(Collection $equipos)
    {
        $equipoIds = $equipos->pluck('id')->filter()->unique()->values();

        $accesorioIds = $equipos
            ->flatMap(fn ($equipo) => $equipo->accesoriosEquipos ?? collect())
            ->pluck('id')
            ->filter()
            ->unique()
            ->values();

        // 1 consulta: accesorios relacionados que están en el pivote de una baja VIGENTE.
        if ($accesorioIds->isNotEmpty()) {
            $this->accesoriosDeBaja = AccesoriosEquipo::query()
                ->whereIn('id', $accesorioIds)
                ->whereHas('bajasEquipos', fn ($q) => $q->where('estado', 'VIGENTE'))
                ->pluck('id')
                ->mapWithKeys(fn ($id) => [(int) $id => true])
                ->all();
        }

        // 2 consultas: préstamos ACTIVOS de los equipos exportados (con su préstamo).
        if ($equipoIds->isNotEmpty()) {
            $detalles = PrestamoEquipo::query()
                ->whereIn('equipo_id', $equipoIds)
                ->whereHas('prestamo', fn ($q) => $q->where('estado', 'ACTIVO'))
                ->with('prestamo')
                ->orderByDesc('id')
                ->get();

            foreach ($detalles as $detalle) {
                $equipoId = (int) $detalle->equipo_id;

                // Se conserva el préstamo activo más reciente que indique la ubicación.
                if (isset($this->prestamosPorEquipo[$equipoId])) {
                    continue;
                }

                $texto = self::extraerPrestadoEn($detalle->prestamo->observacion ?? null);

                if ($texto !== null) {
                    $this->prestamosPorEquipo[$equipoId] = $texto;
                }
            }
        }
    }

    /**
     * OBSERVACIONES del equipo aplicando la prioridad requerida.
     */
    public function observacionEquipo($equipo): string
    {
        if (($equipo->situacion_administrativa ?? null) === 'DE_BAJA') {
            return self::DADO_DE_BAJA;
        }

        if (isset($this->prestamosPorEquipo[(int) $equipo->id])) {
            return $this->prestamosPorEquipo[(int) $equipo->id];
        }

        // Misma expresión que usaban las hojas antes del cambio.
        return strtoupper(
            $equipo->especificacionesLaptops->observaciones
                ?? $equipo->especificacionesEquipo->observaciones
                ?? $equipo->observacion
                ?? '-'
        );
    }

    /**
     * OBSERVACIONES del accesorio: DADO DE BAJA solo si fue incluido en una baja vigente.
     * Para accesorios cargados fuera del constructor se acepta el atributo
     * en_baja_vigente (withExists) calculado en la misma consulta.
     */
    public function observacionAccesorio($accesorio, bool $multibyte = false): string
    {
        $enBaja = isset($this->accesoriosDeBaja[(int) $accesorio->id])
            || (bool) ($accesorio->en_baja_vigente ?? false);

        if ($enBaja) {
            return self::DADO_DE_BAJA;
        }

        $valor = $accesorio->observaciones ?? '-';

        return $multibyte ? mb_strtoupper($valor) : strtoupper($valor);
    }

    /**
     * Número de serie tal como está almacenado (sin convertir ni recortar).
     */
    public static function serie($valor): string
    {
        if ($valor === null || $valor === '') {
            return '-';
        }

        return (string) $valor;
    }

    /**
     * Extrae "PRESTADO EN 'UBICACIÓN'" de la observación general del préstamo.
     * Devuelve null si el texto no indica una ubicación (no se inventan datos).
     */
    public static function extraerPrestadoEn(?string $observacion): ?string
    {
        if ($observacion === null || trim($observacion) === '') {
            return null;
        }

        $patron = '/PRESTADO\s+EN\s*:?\s*(?:\'([^\']+)\'|"([^"]+)"|‘([^’]+)’|“([^”]+)”|([^\r\n;,.]+))/iu';

        if (!preg_match($patron, $observacion, $m)) {
            return null;
        }

        $ubicacion = '';
        for ($i = 1; $i <= 5; $i++) {
            if (isset($m[$i]) && trim($m[$i]) !== '') {
                $ubicacion = trim($m[$i]);
                break;
            }
        }

        if ($ubicacion === '') {
            return null;
        }

        return "PRESTADO EN '" . mb_strtoupper($ubicacion, 'UTF-8') . "'";
    }
}
