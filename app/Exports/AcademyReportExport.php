<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AcademyReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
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
            'ingresos'  => ['Fecha', 'Alumno', 'Plan', 'Monto', 'Promoción', 'Método'],
            'alumnos'   => ['Nombre', 'CI', 'Teléfono', 'Tutor', 'Grupo', 'Estado'],
            'asistencia' => ['Fecha', 'Alumno', 'Grupo', 'Entrada', 'Puntual'],
            'morosos'   => ['Alumno', 'Plan', 'Grupo', 'Días Mora', 'Monto Adeudado'],
            'payroll'   => ['Empleado', 'Período', 'Horas Pagables', 'Monto Pagado', 'Fecha Pago'],
            'ocupacion' => ['Grupo', 'Capacidad', 'Inscritos', 'Ocupación %', 'Profesor'],
            default     => ['Datos'],
        };
    }

    public function map($row): array
    {
        if (is_array($row)) {
            return $this->mapearArray($row);
        }

        return match ($this->type) {
            'ingresos' => [
                $row->created_at?->format('d/m/Y'),
                $row->student?->person?->full_name,
                $row->enrollment?->plan?->name,
                (float) $row->amount,
                $row->promotion?->name ?? 'Sin promoción',
                $row->payment_method,
            ],
            'alumnos' => [
                $row->person?->full_name,
                $row->person?->ci_number,
                $row->person?->phone ?? $row->person?->whatsapp_phone,
                $row->person?->student ? ($row->tutor_name ?? '') : '',
                $row->enrollments->first()?->group?->name ?? '',
                $row->is_active ? 'Activo' : 'Inactivo',
            ],
            'asistencia' => [
                $row->date?->format('d/m/Y'),
                $row->student?->person?->full_name,
                $row->group?->name,
                $row->entry_time,
                $row->is_within_window ? 'Sí' : 'No',
            ],
            'payroll' => [
                $row->employee?->person?->full_name,
                $row->period_description,
                (float) $row->hours_payable,
                (float) $row->amount_paid,
                $row->paid_at?->format('d/m/Y'),
            ],
            default => [],
        };
    }

    private function mapearArray(array $row): array
    {
        return match ($this->type) {
            'morosos' => [
                $row['student'] ?? '',
                $row['plan'] ?? '',
                $row['group'] ?? '',
                $row['dias_mora'] ?? 0,
                $row['monto'] ?? 0,
            ],
            'ocupacion' => [
                $row['name'] ?? '',
                $row['capacidad'] ?? 0,
                $row['inscritos'] ?? 0,
                $row['ocupacion'] ?? 0,
                $row['profesor'] ?? '',
            ],
            default => array_values($row),
        };
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
