<?php

namespace App\Services;

use InvalidArgumentException;

class AirflowCalculator
{
    public const CFM_TO_M3H = 1.699;

    /** Konversi debit mentah ke m3/jam. */
    public function toM3h(float $value, string $unit): float
    {
        return match ($unit) {
            'm3h' => $value,
            'cfm' => $value * self::CFM_TO_M3H,
            default => throw new InvalidArgumentException("Satuan airflow tidak dikenal: {$unit}"),
        };
    }

    public function areaForPoint(array $point): float
    {
        return match ($point['device_type']) {
            'ac', 'exhaust' => (float) $point['length_m'] * (float) $point['width_m'],
            'fan' => M_PI * (float) $point['radius_m'] ** 2,
            default => throw new InvalidArgumentException('Jenis perangkat airflow tidak dikenal.'),
        };
    }

    /** Jumlah debit seluruh diffuser/grill: kecepatan (m/s) x luas (m2) x 3600. */
    public function fromPoints(iterable $points): float
    {
        $total = 0.0;
        foreach ($points as $p) {
            $total += (float) $p['velocity_ms'] * (float) $p['area_m2'] * 3600;
        }

        return $total;
    }

    public function ach(float $airflowM3h, float $volumeM3): ?float
    {
        return $volumeM3 > 0 ? round($airflowM3h / $volumeM3, 2) : null;
    }
}
