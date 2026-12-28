<?php

namespace App\Http\Requests;

use App\Models\Instrument;
use App\Models\Measurement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMeasurementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi dilakukan di route middleware dan MeasurementPolicy
    }

    private function hasLegacyAirflow(): bool
    {
        $measurement = $this->route('measurement');

        return $measurement instanceof Measurement
            && (in_array($measurement->airflow_unit, ['m3h', 'cfm'], true)
                || ($measurement->airflow_unit === 'points' && $measurement->points()->where('parameter', 'airflow')->whereNull('device_type')->exists()));
    }

    public function rules(): array
    {
        return [
            'ward_id' => ['required', 'exists:wards,id'],
            'room_id' => ['required', Rule::exists('rooms', 'id')
                ->where('ward_id', $this->input('ward_id'))->where('is_active', true)],
            'measured_at' => ['required', 'date', 'before_or_equal:now'],

            'lux_value' => ['nullable', 'numeric', 'between:0,100000'],
            'lux_points' => ['nullable', 'array', 'max:30'],
            'lux_points.*' => ['nullable', 'numeric', 'between:0,100000'],
            'temp_value' => ['nullable', 'numeric', 'between:0,50'],
            'humidity_value' => ['nullable', 'numeric', 'between:0,100'],
            'noise_value' => ['nullable', 'numeric', 'between:20,140'],
            'pressure_diff_pa' => ['nullable', 'numeric', 'between:-200,200'],

            'airflow_unit' => ['nullable', Rule::in($this->hasLegacyAirflow() ? ['points', 'legacy'] : ['points'])],
            'airflow_points' => ['exclude_unless:airflow_unit,points', 'required', 'array', 'min:1'],
            'airflow_points.*.id' => ['nullable', 'integer', 'distinct', Rule::exists('measurement_points', 'id')->where('measurement_id', $this->route('measurement')?->id)->where('parameter', 'airflow')],
            'airflow_points.*.device_type' => ['required', Rule::in(['ac', 'exhaust', 'fan'])],
            'airflow_points.*.velocities' => ['required_without:airflow_points.*.velocity_ms', 'array', 'min:1', 'max:5'],
            'airflow_points.*.velocities.*' => ['required', 'numeric', 'between:0,30', 'decimal:0,2'],
            'airflow_points.*.velocity_ms' => ['required_without:airflow_points.*.velocities', 'numeric', 'between:0,30', 'decimal:0,2'],
            'airflow_points.*.length_m' => ['exclude_unless:airflow_points.*.device_type,ac,exhaust', 'required', 'numeric', 'gt:0', 'max:99', 'decimal:0,4'],
            'airflow_points.*.width_m' => ['exclude_unless:airflow_points.*.device_type,ac,exhaust', 'required', 'numeric', 'gt:0', 'max:99', 'decimal:0,4'],
            'airflow_points.*.radius_m' => ['exclude_unless:airflow_points.*.device_type,fan', 'required', 'numeric', 'gt:0', 'max:50', 'decimal:0,4'],
            'airflow_points.*.label' => ['nullable', 'string', 'max:50'],

            'instrument_ids' => ['sometimes', 'array', 'min:1'],
            'instrument_ids.*' => ['integer', function ($attr, $value, $fail) {
                $i = Instrument::find($value);
                if (! $i || ! $i->is_active) {
                    return $fail('Alat ukur tidak valid.');
                }
                if ($i->calibration_due->lt($this->date('measured_at'))) {
                    $fail("Kalibrasi {$i->name} sudah kedaluwarsa pada tanggal pengukuran.");
                }
            }],
            'notes' => ['nullable', 'string', 'max:2000'],
            'photos.*' => ['nullable', 'image', 'max:4096'],
        ];
    }
}
