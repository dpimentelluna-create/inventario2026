<?php

namespace App\Exports;

use Maatwebsite\Excel\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Fuerza a TEXTO las columnas de números de serie de una hoja.
 *
 * La hoja que use este trait debe implementar WithCustomValueBinder y definir:
 *   - columnasSerie(): array  (letras de columna, p. ej. ['C', 'N'])
 *   - filaInicioSerie(): int  (primera fila de datos)
 *
 * El valor se guarda con tipo explícito STRING, por lo que Excel no lo
 * convierte en número, fecha, notación científica ni fórmula, y se conservan
 * ceros iniciales, guiones y letras. El resto de celdas se procesa con el
 * binder por defecto de Laravel Excel (N° sigue siendo numérico).
 */
trait SeriesComoTexto
{
    public function bindValue(Cell $cell, $value)
    {
        if (
            $value !== null
            && $cell->getRow() >= $this->filaInicioSerie()
            && in_array($cell->getColumn(), $this->columnasSerie(), true)
        ) {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);

            return true;
        }

        return (new DefaultValueBinder())->bindValue($cell, $value);
    }

    /**
     * Aplica el formato de celda TEXTO (@) a las columnas de serie.
     */
    protected function aplicarFormatoTextoSeries(Worksheet $sheet, int $ultimaFila): void
    {
        if ($ultimaFila < $this->filaInicioSerie()) {
            return;
        }

        foreach ($this->columnasSerie() as $columna) {
            $sheet->getStyle($columna . $this->filaInicioSerie() . ':' . $columna . $ultimaFila)
                ->getNumberFormat()
                ->setFormatCode('@');
        }
    }
}
