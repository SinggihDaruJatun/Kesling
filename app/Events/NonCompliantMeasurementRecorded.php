<?php

namespace App\Events;

use App\Models\Measurement;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NonCompliantMeasurementRecorded
{
    use Dispatchable, SerializesModels;

    public function __construct(public Measurement $measurement) {}
}
