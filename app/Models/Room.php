<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function measurements()
    {
        return $this->hasMany(Measurement::class);
    }

    public function schedule()
    {
        return $this->hasOne(MeasurementSchedule::class);
    }
}
