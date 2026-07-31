<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StoreReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $data;
    protected $type;

    public function __construct($data, $type)
    {
        $this->data = $data;
        $this->type = $type;
    }

    public function collection()
    {
        return collect($this->data);
    }

    public function headings(): array
    {
        return match ($this->type) {
            'ventas'      => ['Ticket', 'Fecha', 'Método', 'Descuento', 'Total'],
            'top'         => ['Producto', 'Total Vendido', 'Total Ingreso'],
            'stock-bajo'  => ['Código', 'Producto', 'Stock', 'Stock Mínimo', 'Estado'],
            default       => ['Datos'],
        };
    }

    public function map($row): array
    {
        return match ($this->type) {
            'ventas' => [
                $row->ticket_number,
                $row->created_at?->format('d/m/Y H:i'),
                $row->payment_method,
                (float) $row->discount_amount,
                (float) $row->total,
            ],
            'top' => [
                $row->name ?? $row->product_name,
                $row->total_vendido ?? 0,
                (float) ($row->total_ingreso ?? 0),
            ],
            'stock-bajo' => [
                $row->code,
                $row->name,
                $row->stock,
                $row->min_stock,
                $row->stock <= 0 ? 'Agotado' : 'Stock bajo',
            ],
            default => [],
        };
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
