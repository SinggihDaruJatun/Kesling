<?php

namespace Tests\Unit;

use App\Services\AirflowCalculator;
use PHPUnit\Framework\TestCase;

class AirflowCalculatorTest extends TestCase
{
    public function test_cfm_dikonversi_ke_m3_per_jam(): void
    {
        $this->assertEqualsWithDelta(1699.0, (new AirflowCalculator)->toM3h(1000, 'cfm'), 0.001);
    }

    public function test_ach_dihitung_dari_debit_dan_volume(): void
    {
        $this->assertSame(12.0, (new AirflowCalculator)->ach(600, 50.0));
    }

    public function test_debit_dari_beberapa_diffuser_dijumlahkan(): void
    {
        $q = (new AirflowCalculator)->fromPoints([
            ['velocity_ms' => 0.5, 'area_m2' => 0.09], // 162 m3/jam
            ['velocity_ms' => 1.0, 'area_m2' => 0.09], // 324 m3/jam
        ]);
        $this->assertEqualsWithDelta(486.0, $q, 0.001);
    }
}
