<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EquiposDetallesSheet implements FromCollection, WithEvents, WithStyles, WithColumnWidths, WithTitle, WithCustomValueBinder
{
    use SeriesComoTexto;

    protected Collection $equipos;

    public function title(): string
    {
        return 'DETALLES EQUIPO';
    }

    public function __construct(Collection $equipos)
    {
        $this->equipos = $equipos;
    }

    /**
     * Columna de número de serie: C.
     */
    protected function columnasSerie(): array
    {
        return ['C'];
    }

    protected function filaInicioSerie(): int
    {
        return 7;
    }

    public function collection()
    {
        $filas = collect();

        for ($i = 1; $i <= 5; $i++) {
            $filas->push(array_fill(0, 9, ''));
        }

        $filas->push([
            'N°',
            'TIPO',
            'NÚM. SERIE',
            'PROCESADOR',
            'RAM',
            'DISCO DURO',
            'SISTEMA OPERATIVO',
            'COLOR',
            'DESCRIPCIÓN',
        ]);

        $indice = 1;

        foreach ($this->equipos as $equipo) {
            $tipo = strtoupper($equipo->tipoEquipo->nombre ?? '-');
            $serie = ObservacionesExcelEquipos::serie($equipo->num_serie);

            $procesador = '-';
            $ram = '-';
            $disco = '-';
            $sistemaOperativo = '-';
            $color = '-';
            $descripcion = '-';

            if ($equipo->especificacionesLaptops) {
                $procesador = strtoupper($equipo->especificacionesLaptops->procesador ?? '-');
                $ram = strtoupper($equipo->especificacionesLaptops->ram ?? '-');
                $disco = strtoupper($equipo->especificacionesLaptops->disco_duro ?? '-');
                $sistemaOperativo = strtoupper($equipo->especificacionesLaptops->sistema_operativo ?? '-');
                $color = strtoupper($equipo->especificacionesLaptops->color ?? '-');
            } elseif ($equipo->especificacionesEquipo) {
                $color = strtoupper($equipo->especificacionesEquipo->color ?? '-');
                $descripcion = strtoupper($equipo->especificacionesEquipo->descripcion ?? '-');
            }

            $filas->push([
                $indice,
                $tipo,
                $serie,
                $procesador,
                $ram,
                $disco,
                $sistemaOperativo,
                $color,
                $descripcion,
            ]);

            $indice++;
        }

        return $filas;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 20,
            'C' => 22,
            'D' => 30,
            'E' => 15,
            'F' => 22,
            'G' => 24,
            'H' => 18,
            'I' => 40,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'FORMATO PARA REGISTRO DE EQUIPOS TECNOLOGICOS');
                $sheet->getStyle('A1:I1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(22);

                $ubicaciones = $this->equipos
                    ->map(fn ($equipo) => mb_strtoupper(trim($equipo->ubicacione->nombre ?? '')))
                    ->filter()
                    ->unique();

                $ubicacionReporte = $ubicaciones->count() === 1
                    ? $ubicaciones->first()
                    : ($ubicaciones->count() ? 'VARIAS' : '-');

                $fechaReporte = now()->format('d-m-Y');

                $sheet->setCellValue('B2', 'RESPONSABLE');
                $sheet->mergeCells('C2:E2');
                $sheet->setCellValue('C2', 'ING. MICHAEL CABOS OLIVARES');
                $sheet->setCellValue('G2', 'UBICACIÓN');
                $sheet->mergeCells('H2:I2');
                $sheet->setCellValue('H2', $ubicacionReporte);

                $sheet->setCellValue('B3', 'CARGO');
                $sheet->mergeCells('C3:E3');
                $sheet->setCellValue('C3', 'COORDINADOR DE INNOVACION Y SOPORTE TECNOLOGICO');
                $sheet->setCellValue('G3', 'FECHA');
                $sheet->mergeCells('H3:I3');
                $sheet->setCellValue('H3', $fechaReporte);

                foreach (['B2:E2', 'G2:I2', 'B3:E3', 'G3:I3'] as $rango) {
                    $sheet->getStyle($rango)->applyFromArray([
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                        ],
                        'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                    ]);
                }

                foreach (['B2', 'G2', 'B3', 'G3'] as $celda) {
                    $sheet->getStyle($celda)->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['argb' => 'FFD6A84F'],
                        ],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                }

                $sheet->getRowDimension(2)->setRowHeight(18);
                $sheet->getRowDimension(3)->setRowHeight(18);
                $sheet->getRowDimension(4)->setRowHeight(8);

                $sheet->mergeCells('A5:I5');
                $sheet->setCellValue('A5', 'DETALLES Y ESPECIFICACIONES DE LOS EQUIPOS');
                $sheet->getStyle('A5:I5')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $headers = [
                    'A6' => 'N°',
                    'B6' => 'TIPO',
                    'C6' => 'NÚM. SERIE',
                    'D6' => 'PROCESADOR',
                    'E6' => 'RAM',
                    'F6' => 'DISCO DURO',
                    'G6' => 'SISTEMA OPERATIVO',
                    'H6' => 'COLOR',
                    'I6' => 'DESCRIPCIÓN',
                ];

                foreach ($headers as $celda => $valor) {
                    $sheet->setCellValue($celda, $valor);
                }

                $sheet->getStyle('A6:I6')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 9],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FF90EE90'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);
                $sheet->getRowDimension(6)->setRowHeight(28);

                $highestRow = $sheet->getHighestRow();

                if ($highestRow >= 7) {
                    $sheet->getStyle('A7:I' . $highestRow)->applyFromArray([
                        'font' => ['size' => 9],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical' => Alignment::VERTICAL_CENTER,
                            'wrapText' => true,
                        ],
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                        ],
                    ]);

                    for ($fila = 7; $fila <= $highestRow; $fila++) {
                        $sheet->getRowDimension($fila)->setRowHeight(24);
                    }

                    // N.º: centrado y con formato numérico 00.
                    $sheet->getStyle('A7:A' . $highestRow)
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle('A7:A' . $highestRow)
                        ->getNumberFormat()
                        ->setFormatCode('00');

                    // Números de serie con formato de celda TEXTO (@).
                    $this->aplicarFormatoTextoSeries($sheet, $highestRow);

                    // Detalles: alineación izquierda y centrado vertical.
                    $sheet->getStyle('D7:I' . $highestRow)
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                    $sheet->setAutoFilter('A6:I' . $highestRow);
                }
            },
        ];
    }
}