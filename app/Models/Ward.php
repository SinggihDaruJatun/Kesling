<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ward extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function standards()
    {
        return $this->hasMany(WardStandard::class);
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
