<?php

namespace App\Listeners;

use App\Enums\UserRole;
use App\Events\NonCompliantMeasurementRecorded;
use App\Models\User;
use App\Notifications\NonCompliantMeasurementNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotifyVerifiersOfNonCompliance implements ShouldQueue
{
    public function handle(NonCompliantMeasurementRecorded $e): void
    {
        User::where('role', UserRole::Verifikator)->where('is_active', true)->get()
            ->each->notify(new NonCompliantMeasurementNotification($e->measurement));
    }
}
