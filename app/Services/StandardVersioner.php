<?php

namespace App\Services;

use App\Models\{User, Ward, WardStandard};
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class StandardVersioner
{
    public function publish(Ward $ward, array $values, CarbonInterface $effectiveFrom, User $by): WardStandard
    {
        return DB::transaction(function () use ($ward, $values, $effectiveFrom, $by) {
            // tutup versi sebelumnya sehari sebelum versi baru berlaku
            $ward->standards()->whereNull('effective_to')
                ->update(['effective_to' => $effectiveFrom->copy()->subDay()]);

            return $ward->standards()->create($values + [
                'effective_from' => $effectiveFrom,
                'created_by'     => $by->id,
            ]);
        });
    }
}
