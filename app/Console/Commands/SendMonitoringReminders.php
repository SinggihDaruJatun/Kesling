<?php

namespace App\Console\Commands;

use App\Models\{CorrectiveAction, Instrument, MeasurementSchedule};
use Illuminate\Console\Command;

class SendMonitoringReminders extends Command
{
    protected $signature = 'monitoring:remind';
    protected $description = 'Kirim pengingat jadwal pengukuran, kalibrasi alat, dan tindak lanjut terlambat';

    public function handle(): int
    {
        $dueSchedules = MeasurementSchedule::where('is_active', true)
            ->whereDate('next_due_date', '<=', now()->addDays(3))->count();
        $dueInstruments = Instrument::where('is_active', true)
            ->whereDate('calibration_due', '<=', now()->addDays(config('monitoring.calibration_warning_days', 30)))->count();
        $overdueActions = CorrectiveAction::whereIn('status', ['open', 'in_progress'])
            ->whereDate('due_date', '<', now())->count();

        $this->info("Pengingat: {$dueSchedules} jadwal jatuh tempo, {$dueInstruments} alat perlu kalibrasi, {$overdueActions} tindak lanjut terlambat.");
        return self::SUCCESS;
    }
}
