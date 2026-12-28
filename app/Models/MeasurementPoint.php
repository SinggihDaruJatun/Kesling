<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeasurementPoint extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['velocities' => 'array'];
    }

    public function measurement()
    {
        return $this->belongsTo(Measurement::class);
    }
}
