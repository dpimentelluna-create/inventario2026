<?php

namespace App\Exports;

use App\Models\Prestamo;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Acta individual de préstamo en Excel.
 *
 * Sigue la misma estructura que el acta PDF (plantilla institucional):
 * datos personales, datos del equipo, observaciones del préstamo,
 * especificaciones, detalle de accesorios, texto legal y firmas.
 *
 * Las observaciones se leen cada una de su propia columna y nunca se
 * sustituyen entre sí:
 *  - prestamos.observacion            -> observación general
 *  - prestamo_equipos.observacion     -> observación del equipo en el préstamo
 *  - prestamo_accesorios.observacion  -> observación del accesorio en el préstamo
 *  - especificaciones_*.observaciones -> observaciones técnicas
 * Las observaciones permanentes del inventario no se imprimen en el acta.
 */
class ActaPrestamoExport implements FromArray, WithEvents
{
    private const TEXTO_LEGAL = 'Certifico que los elementos detallados en el presente documento, me han sido entregados para mi cuidado y custodia con el próposito de cumplir con las tareas y asignaciones propias a mi cargo, siendo estos de mi única y exclusiva responsabilidad. Me comprometo a usar correctamente los equipos y solo para uso de los fines establecidos, a no instalar ni permitir la instalacion de software por personas ajenas al grupo interno de trabajo de soporte técnico.';

    // Caracteres aproximados por línea en un rango combinado B:H.
    private const CARACTERES_LINEA = 120;

    // Alto aproximado (en puntos) de una hoja A4 ya escalada al ancho.
    private const ALTO_PAGINA = 1000;

    public function __construct(protected Prestamo $prestamo)
    {
    }

    public function array(): array
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $this->pintar($sheet);
            },
        ];
    }

    /** Texto en mayúsculas y sin espacios sobrantes. */
    private function limpiar(mixed $valor): string
    {
        return mb_strtoupper(trim((string) $valor));
    }

    /** Escribe siempre como texto (evita que un texto que empiece con "=" se interprete como fórmula). */
    private function texto(Worksheet $sheet, string $celda, string $valor): void
    {
        $sheet->setCellValueExplicit($celda, $valor, DataType::TYPE_STRING);
    }

    /** Alto de fila según la longitud del texto en un rango combinado. */
    private function altoPara(string $texto, int $caracteresPorLinea = self::CARACTERES_LINEA): float
    {
        $lineas = 0;
        foreach (preg_split('/\R/u', $texto) as $parte) {
            $lineas += max(1, (int) ceil(mb_strlen($parte) / $caracteresPorLinea));
        }

        return max(18, $lineas * 14.5 + 4);
    }

    private function pintar(Worksheet $sheet): void
    {
        $prestamo = $this->prestamo;
        $docente = $prestamo->docente;

        $sheet->getColumnDimension('A')->setWidth(3);
        foreach (['B' => 22, 'C' => 18, 'D' => 18, 'E' => 20, 'F' => 16, 'G' => 16, 'H' => 26] as $col => $ancho) {
            $sheet->getColumnDimension($col)->setWidth($ancho);
        }

        // Altura acumulada (puntos) para controlar los saltos de página.
        $alto = [];
        $registrarAlto = function (int $fila, float $h) use ($sheet, &$alto) {
            $sheet->getRowDimension($fila)->setRowHeight($h);
            $alto[$fila] = $h;
        };

        /* ------------------------- Encabezado ------------------------- */
        $sheet->mergeCells('B2:H2');
        $this->texto($sheet, 'B2', 'INSTITUCION EDUCATIVA 88021 "ALFONSO UGARTE"');
        $sheet->mergeCells('B3:H3');
        $this->texto($sheet, 'B3', 'ACTA DE ENTREGA DE EQUIPOS DE COMPUTO');
        $registrarAlto(2, 18.75);
        $registrarAlto(3, 18.75);

        /* ---------------------- Datos personales ---------------------- */
        $sheet->mergeCells('B5:H5');
        $this->texto($sheet, 'B5', 'DATOS PERSONALES BENEFICIARIO');
        $personales = [
            6 => ['NOMBRES', $docente->nombres ?? ''],
            7 => ['APELLIDOS', $docente->apellidos ?? ''],
            8 => ['DNI', $docente->dni ?? ''],
            9 => ['CORREO', $docente->correo ?? ''],
            10 => ['CELULAR', $docente->celular ?? ''],
        ];
        foreach ($personales as $fila => [$etiqueta, $valor]) {
            $this->texto($sheet, 'B' . $fila, $etiqueta);
            $sheet->mergeCells('C' . $fila . ':H' . $fila);
            $this->texto($sheet, 'C' . $fila, $this->limpiar($valor));
        }

        /* ----------------------- Datos del equipo ---------------------- */
        $sheet->mergeCells('B12:H12');
        $this->texto($sheet, 'B12', 'DATOS DEL EQUIPO');
        $sheet->mergeCells('B13:B14');
        $sheet->mergeCells('C13:C14');
        $sheet->mergeCells('D13:D14');
        $sheet->mergeCells('E13:E14');
        $sheet->mergeCells('F13:H13');
        $this->texto($sheet, 'B13', 'EQUIPO');
        $this->texto($sheet, 'C13', 'MARCA');
        $this->texto($sheet, 'D13', 'MODELO');
        $this->texto($sheet, 'E13', 'SERIE');
        $this->texto($sheet, 'F13', 'ACCESORIO');
        $this->texto($sheet, 'F14', 'TIPO');
        $this->texto($sheet, 'G14', 'MARCA');
        $this->texto($sheet, 'H14', 'SERIE');

        $fila = 15;
        $inicioEquipos = $fila;
        $equiposPrestamo = $prestamo->prestamoEquipos;

        foreach ($equiposPrestamo as $prestamoEquipo) {
            $equipo = $prestamoEquipo->equipo;
            $accesorios = $prestamoEquipo->prestamoAccesorios;

            $tipos = [];
            $marcas = [];
            $series = [];
            foreach ($accesorios as $filaAcc) {
                $acc = $filaAcc->accesorioEquipo;
                $tipos[] = $this->limpiar($acc->tipo ?? '-') ?: '-';
                $marcas[] = $this->limpiar($acc->marca ?? '-') ?: '-';
                $series[] = $this->limpiar($acc->num_serie ?? '-') ?: '-';
            }

            $this->texto($sheet, 'B' . $fila, $this->limpiar($equipo->tipoEquipo->nombre ?? '-') ?: '-');
            $this->texto($sheet, 'C' . $fila, $this->limpiar($equipo->marca ?? '-') ?: '-');
            $this->texto($sheet, 'D' . $fila, $this->limpiar($equipo->modelo ?? '-') ?: '-');
            $this->texto($sheet, 'E' . $fila, $this->limpiar($equipo->num_serie ?? '-') ?: '-');
            $this->texto($sheet, 'F' . $fila, $tipos ? implode("\n", $tipos) : '-');
            $this->texto($sheet, 'G' . $fila, $marcas ? implode("\n", $marcas) : '-');
            $this->texto($sheet, 'H' . $fila, $series ? implode("\n", $series) : '-');
            $registrarAlto($fila, max(18, count($tipos) * 15 + 3));
            $fila++;
        }

        if ($fila === $inicioEquipos) {
            // Préstamo sin equipos: una fila informativa.
            $sheet->mergeCells('B' . $fila . ':H' . $fila);
            $this->texto($sheet, 'B' . $fila, 'SIN EQUIPOS REGISTRADOS');
            $registrarAlto($fila, 18);
            $fila++;
        }

        $finEquipos = $fila - 1;

        /* ------------------- Observaciones del préstamo ------------------- */
        // Cada observación se muestra únicamente cuando tiene contenido.
        $fila++;
        $inicioObs = $fila;
        $lineasObs = [];

        // 1. Observación general del préstamo.
        $obsGeneral = $this->limpiar($prestamo->observacion ?? '');

        if ($obsGeneral !== '') {
            $lineasObs[] = 'OBS. GENERAL: ' . $obsGeneral;
        }

        // 2. Observaciones particulares de cada equipo.
        foreach ($equiposPrestamo as $prestamoEquipo) {
            $equipo = $prestamoEquipo->equipo;

            $obsEquipo = $this->limpiar($prestamoEquipo->observacion ?? '');

            if ($obsEquipo !== '') {
                $tipoEquipo = $this->limpiar($equipo->tipoEquipo->nombre ?? 'EQUIPO');
                $marcaEquipo = $this->limpiar($equipo->marca ?? '');
                $nombreEquipo = trim($tipoEquipo . ' ' . $marcaEquipo);

                $lineasObs[] = 'OBS. DEL EQUIPO - ' . $nombreEquipo . ': ' . $obsEquipo;
            }

            // 3. Observaciones particulares de cada accesorio.
            foreach ($prestamoEquipo->prestamoAccesorios as $filaAcc) {
                $acc = $filaAcc->accesorioEquipo;
                $obsAccesorio = $this->limpiar($filaAcc->observacion ?? '');

                if ($obsAccesorio !== '') {
                    $tipoAccesorio = $this->limpiar($acc->tipo ?? 'ACCESORIO');
                    $marcaAccesorio = $this->limpiar($acc->marca ?? '');
                    $nombreAccesorio = trim($tipoAccesorio . ' ' . $marcaAccesorio);

                    $lineasObs[] = 'OBS. DEL ACCESORIO - ' . $nombreAccesorio . ': ' . $obsAccesorio;
                }
            }
        }

        foreach ($lineasObs as $linea) {
            $sheet->mergeCells('B' . $fila . ':H' . $fila);
            $this->texto($sheet, 'B' . $fila, $linea);
            $registrarAlto($fila, $this->altoPara($linea));
            $sheet->getStyle('B' . $fila)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                ->setVertical(Alignment::VERTICAL_TOP);
            $fila++;
        }

        $finObs = $fila - 1;


        /* ---------------- Especificaciones generales equipo ---------------- */
        $fila++;
        $inicioSpecs = $fila;
        $sheet->mergeCells('B' . $fila . ':H' . $fila);
        $this->texto($sheet, 'B' . $fila, 'ESPECIFICACIONES GENERALES EQUIPO');
        $filasSeccion = [$fila];
        $fila++;

        foreach ($equiposPrestamo as $prestamoEquipo) {
            $equipo = $prestamoEquipo->equipo;
            $laptop = $equipo->especificacionesLaptops;
            $otro = $equipo->especificacionesEquipo;

            $especificaciones = $this->limpiar(implode(' | ', array_filter([
                $laptop->procesador ?? null,
                $laptop->ram ?? null,
                $laptop->disco_duro ?? null,
                $otro->descripcion ?? null,
            ]))) ?: '-';
            $color = $this->limpiar($laptop->color ?? $otro->color ?? '-') ?: '-';
            $estado = $this->limpiar($prestamoEquipo->estado ?? $laptop->estado ?? $otro->estado ?? '-') ?: '-';

            // Observaciones TÉCNICAS: cada una con su etiqueta, sin mezclarlas con las del préstamo.
            $tecnicaLaptop = $this->limpiar($laptop->observaciones ?? '');
            $tecnicaEquipo = $this->limpiar($otro->observaciones ?? '');
            $partesTecnicas = [];
            if ($tecnicaLaptop !== '') {
                $partesTecnicas[] = '(LAPTOP) ' . $tecnicaLaptop;
            }
            if ($tecnicaEquipo !== '') {
                $partesTecnicas[] = '(EQUIPO) ' . $tecnicaEquipo;
            }
            $textoTecnico = 'OBSERVACIONES TÉCNICAS: ' . ($partesTecnicas ? implode(' ', $partesTecnicas) : '-');

            $tipo = $this->limpiar($equipo->tipoEquipo->nombre ?? 'EQUIPO');
            $sheet->mergeCells('B' . $fila . ':E' . $fila);
            $this->texto($sheet, 'B' . $fila, $tipo . ': ' . $especificaciones);
            $this->texto($sheet, 'F' . $fila, 'COLOR: ' . $color);
            $sheet->mergeCells('G' . $fila . ':H' . $fila);
            $this->texto($sheet, 'G' . $fila, 'ESTADO: ' . $estado);
            $registrarAlto($fila, max($this->altoPara($tipo . ': ' . $especificaciones, 70), $this->altoPara('COLOR: ' . $color, 14)));
            $fila++;

            $sheet->mergeCells('B' . $fila . ':H' . $fila);
            $this->texto($sheet, 'B' . $fila, $textoTecnico);
            $registrarAlto($fila, $this->altoPara($textoTecnico));
            $sheet->getStyle('B' . $fila)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('B' . $fila)->getFont()->setBold(false);
            $fila++;
        }
        $finSpecs = $fila - 1;

        /* ------------------------ Detalle de accesorios ------------------------ */
        $inicioDetalle = $fila;
        $sheet->mergeCells('B' . $fila . ':H' . $fila);
        $this->texto($sheet, 'B' . $fila, 'DETALLE ACCESORIOS');
        $filasSeccion[] = $fila;
        $fila++;

        $hayAccesorios = false;
        $filasEtiqueta = [];
        foreach ($equiposPrestamo as $prestamoEquipo) {
            foreach ($prestamoEquipo->prestamoAccesorios as $filaAcc) {
                $hayAccesorios = true;
                $acc = $filaAcc->accesorioEquipo;

                $sheet->mergeCells('B' . $fila . ':D' . $fila);
                $sheet->mergeCells('E' . $fila . ':H' . $fila);
                $this->texto($sheet, 'B' . $fila, 'TIPO: ' . ($this->limpiar($acc->tipo ?? '-') ?: '-'));
                $this->texto($sheet, 'E' . $fila, 'ESTADO: ' . ($this->limpiar($filaAcc->estado ?? $acc->estado ?? '-') ?: '-'));
                $registrarAlto($fila, 18);
                $filasEtiqueta[] = $fila;
                $fila++;

                // Mostrar la observación del accesorio solo cuando tenga contenido.
                $obsAccesorio = $this->limpiar($filaAcc->observacion ?? '');

                if ($obsAccesorio !== '') {
                    $textoObsAcc = 'OBSERVACIONES: ' . $obsAccesorio;

                    $sheet->mergeCells('B' . $fila . ':H' . $fila);
                    $this->texto($sheet, 'B' . $fila, $textoObsAcc);
                    $registrarAlto($fila, $this->altoPara($textoObsAcc));
                    $sheet->getStyle('B' . $fila)->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                    $fila++;
                }
            }
        }

        if (!$hayAccesorios) {
            $sheet->mergeCells('B' . $fila . ':H' . $fila);
            $this->texto($sheet, 'B' . $fila, 'SIN ACCESORIOS');
            $registrarAlto($fila, 18);
            $fila++;
        }
        $finDetalle = $fila - 1;

        /* ---------- Texto legal (fijo, separado de las observaciones) ---------- */
        $fila++;
        $inicioLegal = $fila;
        $sheet->mergeCells('B' . $fila . ':H' . $fila);
        $this->texto($sheet, 'B' . $fila, 'OBSERVACIONES');
        $filasSeccion[] = $fila;
        $fila++;
        $sheet->mergeCells('B' . $fila . ':H' . ($fila + 1));
        $this->texto($sheet, 'B' . $fila, self::TEXTO_LEGAL);
        $registrarAlto($fila, 36);
        $registrarAlto($fila + 1, 36);
        $sheet->getStyle('B' . $fila)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_JUSTIFY)->setVertical(Alignment::VERTICAL_CENTER);
        $finLegal = $fila + 1;
        $fila += 3;

        /* ------------------------------ Entrega ------------------------------ */
        $inicioEntrega = $fila;
        $sheet->mergeCells('B' . $fila . ':H' . $fila);
        $this->texto($sheet, 'B' . $fila, 'ENTREGA DEL EQUIPO');
        $filasSeccion[] = $fila;
        $fila++;
        $sheet->mergeCells('B' . $fila . ':C' . $fila);
        $sheet->mergeCells('D' . $fila . ':E' . $fila);
        $sheet->mergeCells('F' . $fila . ':H' . $fila);
        $this->texto($sheet, 'B' . $fila, 'RECIBE');
        $this->texto($sheet, 'D' . $fila, 'ENTREGA');
        $this->texto($sheet, 'F' . $fila, 'DEVOLUCION');
        $filaEncabezadoFirmas = $fila;
        $fila++;

        $sheet->mergeCells('B' . $fila . ':C' . ($fila + 3));
        $sheet->mergeCells('D' . $fila . ':E' . ($fila + 3));
        $sheet->mergeCells('F' . $fila . ':H' . ($fila + 3));
        $this->texto($sheet, 'B' . $fila, 'FIRMA:');
        $this->texto($sheet, 'D' . $fila, 'FIRMA:');
        $this->texto($sheet, 'F' . $fila, 'FIRMA:');
        for ($i = 0; $i < 4; $i++) {
            $registrarAlto($fila + $i, 22);
        }
        $filaFirma = $fila;
        $fila += 4;

        $fecha = $prestamo->fecha ? $prestamo->fecha->format('d/m/Y') : '';
        $fechaDevolucion = ($prestamo->estado === 'TERMINADO' && $prestamo->fecha_fin)
            ? $prestamo->fecha_fin->format('d/m/Y')
            : '___/___/____';
        $sheet->mergeCells('B' . $fila . ':C' . $fila);
        $sheet->mergeCells('D' . $fila . ':E' . $fila);
        $sheet->mergeCells('F' . $fila . ':H' . $fila);
        $this->texto($sheet, 'B' . $fila, 'FECHA: ' . $fecha);
        $this->texto($sheet, 'D' . $fila, 'FECHA: ' . $fecha);
        $this->texto($sheet, 'F' . $fila, 'FECHA: ' . $fechaDevolucion);
        $registrarAlto($fila, 20);
        $ultima = $fila;

        /* -------------------------------- Estilos -------------------------------- */
        $sheet->getStyle('B2:H' . $ultima)->getFont()->setSize(11);
        $sheet->getStyle('B2:H' . $ultima)->getAlignment()
            ->setVertical(Alignment::VERTICAL_CENTER)
            ->setWrapText(true);

        // Títulos principales
        $sheet->getStyle('B2:H3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Cabeceras de sección (fondo azul)
        $secciones = array_merge(['B5:H5', 'B12:H12'], array_map(fn ($f) => 'B' . $f . ':H' . $f, $filasSeccion));
        foreach ($secciones as $rango) {
            $sheet->getStyle($rango)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1F4E79']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // Cabecera de la tabla de equipos (dorado)
        $sheet->getStyle('B13:H14')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFD6A84F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('B' . $filaEncabezadoFirmas . ':H' . $filaEncabezadoFirmas)->applyFromArray([
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFD6A84F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Etiquetas de datos personales y datos de equipos centrados
        $sheet->getStyle('B6:B10')->getFont()->setBold(true);
        $sheet->getStyle('B' . $inicioEquipos . ':H' . $finEquipos)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Línea TIPO/ESTADO del detalle de accesorios en negrita
        foreach ($filasEtiqueta as $f) {
            $sheet->getStyle('B' . $f . ':H' . $f)->getFont()->setBold(true);
        }

        // Firmas: texto arriba a la izquierda; encabezados y fechas centrados.
        $sheet->getStyle('B' . $filaFirma . ':H' . ($filaFirma + 3))->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
            ->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getStyle('B' . ($filaEncabezadoFirmas + 1) . ':H' . ($filaEncabezadoFirmas + 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . $ultima . ':H' . $ultima)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Bordes solo en los bloques de contenido
        $rangosConBorde = [
            'B2:H3',
            'B5:H10',
            'B12:H' . $finEquipos,
            'B' . $inicioSpecs . ':H' . $finSpecs,
            'B' . $inicioDetalle . ':H' . $finDetalle,
            'B' . $inicioLegal . ':H' . $finLegal,
            'B' . $inicioEntrega . ':H' . $ultima,
        ];

        if ($finObs >= $inicioObs) {
                $rangosConBorde[] = 'B' . $inicioObs . ':H' . $finObs;
            }
        foreach ($rangosConBorde as $rango) {
            $sheet->getStyle($rango)->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
        }

        /* ---------------------------- Impresión A4 ---------------------------- */
        $sheet->getPageSetup()
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setOrientation(PageSetup::ORIENTATION_PORTRAIT)
            ->setFitToPage(true)
            ->setFitToWidth(1)
            ->setFitToHeight(0);
        $sheet->getPageSetup()->setPrintArea('A1:I' . ($ultima + 1));
        $sheet->getPageMargins()->setTop(0.5)->setBottom(0.5)->setLeft(0.4)->setRight(0.4);
        $sheet->getPageSetup()->setHorizontalCentered(true);

        // Evitar que el texto legal y las firmas queden partidos entre páginas:
        // si el bloque final no cabe en la página actual, se inicia una página nueva antes del texto legal.
        $alturaBloqueFinal = 0;
        for ($f = $inicioLegal; $f <= $ultima; $f++) {
            $alturaBloqueFinal += $alto[$f] ?? 15;
        }
        $acumulado = 0;
        for ($f = 1; $f < $inicioLegal; $f++) {
            $acumulado += $alto[$f] ?? 15;
        }
        $restoPagina = fmod($acumulado, self::ALTO_PAGINA);
        if ($acumulado > self::ALTO_PAGINA && $restoPagina + $alturaBloqueFinal > self::ALTO_PAGINA) {
            $sheet->setBreak('B' . ($inicioLegal - 1), Worksheet::BREAK_ROW);
        }
    }
}
