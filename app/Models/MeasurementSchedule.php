<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeasurementSchedule extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'next_due_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}
