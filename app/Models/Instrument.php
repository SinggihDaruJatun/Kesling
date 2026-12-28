<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instrument extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'calibration_date' => 'date',
            'calibration_due' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function measurements()
    {
        return $this->belongsToMany(Measurement::class, 'measurement_instrument');
    }
}
