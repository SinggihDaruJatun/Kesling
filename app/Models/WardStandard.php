<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class WardStandard extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_to' => 'date',
        ];
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function requiresPressure(): bool
    {
        return $this->min_pressure_pa !== null || $this->max_pressure_pa !== null;
    }

    /** Standar yang berlaku untuk sebuah bangsal pada tanggal tertentu. */
    public static function activeFor(int $wardId, CarbonInterface $date): ?self
    {
        return static::where('ward_id', $wardId)
            ->whereDate('effective_from', '<=', $date)
            ->where(fn ($q) => $q->whereNull('effective_to')->orWhereDate('effective_to', '>=', $date))
            ->orderByDesc('effective_from')
            ->first();
    }
}
