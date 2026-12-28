<?php

namespace Tests\Unit;

use App\Enums\{ComplianceStatus, ParameterStatus};
use App\Models\WardStandard;
use App\Services\ComplianceChecker;
use PHPUnit\Framework\TestCase;

class ComplianceCheckerTest extends TestCase
{
    private function standardOk(): WardStandard
    {
        return (new WardStandard)->forceFill([
            'min_lux' => 300, 'max_lux' => 500, 'min_temp' => 19, 'max_temp' => 24,
            'min_humidity' => 40, 'max_humidity' => 60, 'max_noise' => 45,
            'min_ach' => 15, 'max_ach' => 25, 'min_pressure_pa' => 2.5, 'max_pressure_pa' => null,
        ]);
    }

    private array $ok = [
        'lux' => 400, 'temp' => 22, 'humidity' => 50, 'noise' => 40,
        'ach' => 20, 'pressure' => 5,
    ];

    public function test_semua_parameter_sesuai_adalah_MS(): void
    {
        $r = (new ComplianceChecker)->evaluate($this->ok, $this->standardOk());
        $this->assertSame(ComplianceStatus::MS, $r['overall']);
    }

    public function test_satu_parameter_menyimpang_adalah_TMS_dan_tercatat(): void
    {
        $r = (new ComplianceChecker)->evaluate(['noise' => 52] + $this->ok, $this->standardOk());
        $this->assertSame(ComplianceStatus::TMS, $r['overall']);
        $this->assertArrayHasKey('noise', $r['violations']);
    }

    public function test_ach_di_atas_batas_maksimum_adalah_TMS(): void
    {
        $r = (new ComplianceChecker)->evaluate(['ach' => 30] + $this->ok, $this->standardOk());
        $this->assertSame(ParameterStatus::Fail, $r['statuses']['ach']);
    }

    public function test_ach_kosong_bukan_TMS_melainkan_INCOMPLETE(): void
    {
        $r = (new ComplianceChecker)->evaluate(['ach' => null] + $this->ok, $this->standardOk());
        $this->assertSame(ComplianceStatus::Incomplete, $r['overall']);
    }
}
