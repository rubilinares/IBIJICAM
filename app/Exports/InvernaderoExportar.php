<?php

namespace App\Exports;

use App\Models\Invernadero;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;


class InvernaderoExportar implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Invernadero::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'NOMBRE',
            'LONGITUD',
            'LATITUD',
            'ANCHO',
            'ALTO',
            'LARGO',
            'DESCRIPCIÓN',
        ];
    }

    public function map($invernadero): array
    {
        return [
            $invernadero->id,
            $invernadero->nombre,
            $invernadero->longitud,
            $invernadero->latitud,
            $invernadero->ancho,
            $invernadero->alto,
            $invernadero->largo,
            $invernadero->descripcion,
        ];
    }

    public function styles(Worksheet $pagina)
    {
        // Colores encabezado
        $colores1 = [
            'E04848', // Rosa
            '3EDE3E', // Verde
            '5454E2', // Azul
            'E5E254', // Amarillo
            '4DE5E1', // Celeste
            'E357E3', // Lila
            '888888', // Gris
            'FF9021', // Naranja
        ];
        // Colores datos
        $colores2 = [
            'F2B2B2', // Rosa claro
            'B2F2B2', // Verde claro
            'B2B2F2', // Azul claro
            'F2F2B2', // Amarillo claro
            'B2F2F2', // Celeste claro
            'F2B2F2', // Lila claro
            'B2B2B2', // Gris claro
            'FFCC99', // Naranja claro
        ];
        // Hacemos que la tabla comience en el B3
        $pagina->insertNewRowBefore(1);
        $pagina->insertNewRowBefore(1);
        $pagina->insertNewColumnBefore('A');
        // Juntar celdas y agregar titulo a la tabla
        $pagina->mergeCells('B2:I2');
        $pagina->setCellValue('B2', 'Tabla de Invernaderos');
        // Estilos titulo
        $pagina->getStyle('B2:I2')->applyFromArray([
            'font' => [
                'size' => 16,
                'name' => 'Helvetica',
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D9D9D9'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);
        // Ancho de las columnas a partir del contenido
        foreach(range('B','I') as $columna) {
            $pagina->getColumnDimension($columna)->setAutoSize(true);
        }
        // Ancho adicional al ancho anterior
        foreach(range('B','I') as $columna) {
            $pagina->getColumnDimension($columna)->setWidth(($pagina->getColumnDimension($columna)->getWidth()) + 10);
        }
        // Altura de las filas
        $pagina->getDefaultRowDimension()->setRowHeight(20);
        // Fuente
        $pagina->getStyle('B3:I'. $pagina->getHighestRow())->getFont()->setName('Calibri')->setSize(12);
        // Colores, alineación y bordes de todas las celdas del encabezado
        $fila = 3;
        $encabezado_columna = 'B';
        foreach ($colores1 as $color) {
            $pagina->getStyle($encabezado_columna . $fila)->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $color],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ]);
            $encabezado_columna++;
        }
        // Colores, alineación y bordes de todas las celdas de datos
        $fila_inicio = 4;
        foreach (range('B', 'I') as $columna) {
            $pagina->getStyle($columna . $fila_inicio . ':' . $columna . $pagina->getHighestRow())->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $colores2[array_search($columna, range('B', 'I'))]],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ]);
        }
    }
}