<?php

namespace App\Exports;

use App\Models\Measurement;
use Carbon\Carbon;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MeasurementsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private array $filters = []) {}

    public function collection(): Enumerable
    {
        $q = Measurement::with(['room.ward', 'user']);
        if (! empty($this->filters['ward_id'])) {
            $q->whereHas('room', fn ($r) => $r->where('ward_id', $this->filters['ward_id']));
        }
        if (! empty($this->filters['compliance_status'])) {
            $q->where('compliance_status', $this->filters['compliance_status']);
        }
        if (! empty($this->filters['workflow_status'])) {
            $q->where('workflow_status', $this->filters['workflow_status']);
        }
        if (! empty($this->filters['month'])) {
            $month = Carbon::parse($this->filters['month']);
            $q->whereBetween('measured_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()]);
        }
        return $q->latest('measured_at')->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'Bangsal', 'Kamar', 'Lux', 'Suhu (C)', 'RH (%)', 'Bising (dBA)', 'ACH', 'Tekanan (Pa)', 'Kepatuhan', 'Status Alur', 'Petugas'];
    }

    public function map($m): array
    {
        return [
            $m->measured_at?->format('Y-m-d H:i'),
            $m->room?->ward?->name,
            $m->room?->name,
            $m->lux_value,
            $m->temp_value,
            $m->humidity_value,
            $m->noise_value,
            $m->ach_value,
            $m->pressure_diff_pa,
            $m->compliance_status?->value,
            $m->workflow_status?->value,
            $m->user?->name,
        ];
    }
}
