<?php

namespace App\Models;

use App\Enums\{ComplianceStatus, ParameterStatus, WorkflowStatus};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

class Measurement extends Model
{
    use SoftDeletes, LogsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        $statusCasts = [];
        foreach (['lux', 'temp', 'humidity', 'noise', 'ach', 'pressure'] as $p) {
            $statusCasts["{$p}_status"] = ParameterStatus::class;
        }

        return $statusCasts + [
            'measured_at' => 'datetime',
            'verified_at' => 'datetime',
            'violations' => 'array',
            'compliance_status' => ComplianceStatus::class,
            'workflow_status' => WorkflowStatus::class,
        ];
    }

    protected static function booted(): void
    {
        // Sementara: data terverifikasi diizinkan untuk diubah/diperbaiki.
        $guard = function (Measurement $m) {
            if ($m->getRawOriginal('workflow_status') === WorkflowStatus::Verified->value) {
                throw new \LogicException('Data terverifikasi terkunci dan tidak dapat diubah.');
            }
        };
        // static::updating($guard);
        static::deleting($guard);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty();
    }

    public function room() { return $this->belongsTo(Room::class); }
    public function standard() { return $this->belongsTo(WardStandard::class, 'ward_standard_id'); }
    public function user() { return $this->belongsTo(User::class); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }
    public function points() { return $this->hasMany(MeasurementPoint::class); }
    public function instruments() { return $this->belongsToMany(Instrument::class, 'measurement_instrument'); }
    public function correctiveAction() { return $this->hasOne(CorrectiveAction::class); }
    public function attachments() { return $this->morphMany(Attachment::class, 'attachable'); }
}
