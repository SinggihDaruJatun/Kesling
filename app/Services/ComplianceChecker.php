<?php

namespace App\Services;

use App\Enums\{ComplianceStatus, ParameterStatus};
use App\Models\WardStandard;

class ComplianceChecker
{
    /**
     * @param array $v ['lux','temp','humidity','noise','ach','pressure'] (nilai atau null)
     * @return array{statuses: array, violations: array, overall: ComplianceStatus}
     */
    public function evaluate(array $v, WardStandard $s): array
    {
        $rules = [
            'lux'      => [$v['lux'] ?? null,      $s->min_lux,      $s->max_lux],
            'temp'     => [$v['temp'] ?? null,     $s->min_temp,     $s->max_temp],
            'humidity' => [$v['humidity'] ?? null, $s->min_humidity, $s->max_humidity],
            'noise'    => [$v['noise'] ?? null,    null,             $s->max_noise],
            'ach'      => [$v['ach'] ?? null,      $s->min_ach,      $s->max_ach],
        ];
        if ($s->requiresPressure()) {
            $rules['pressure'] = [$v['pressure'] ?? null, $s->min_pressure_pa, $s->max_pressure_pa];
        }

        $statuses = [];
        $violations = [];
        foreach ($rules as $key => [$value, $min, $max]) {
            $status = $this->check($value, $min, $max);
            $statuses[$key] = $status;
            if ($status === ParameterStatus::Fail) {
                $violations[$key] = [
                    'value' => (float) $value,
                    'min'   => $min === null ? null : (float) $min,
                    'max'   => $max === null ? null : (float) $max,
                ];
            }
        }
        if (! $s->requiresPressure()) {
            $statuses['pressure'] = ParameterStatus::NotRequired;
        }

        $overall = match (true) {
            in_array(ParameterStatus::Fail, $statuses, true)        => ComplianceStatus::TMS,
            in_array(ParameterStatus::NotMeasured, $statuses, true) => ComplianceStatus::Incomplete,
            default                                                 => ComplianceStatus::MS,
        };

        return compact('statuses', 'violations', 'overall');
    }

    private function check(mixed $value, mixed $min, mixed $max): ParameterStatus
    {
        if ($value === null || $value === '') {
            return ParameterStatus::NotMeasured;
        }
        $value = (float) $value;
        if ($min !== null && $value < (float) $min) return ParameterStatus::Fail;
        if ($max !== null && $value > (float) $max) return ParameterStatus::Fail;
        return ParameterStatus::Pass;
    }
}
