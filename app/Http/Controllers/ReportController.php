<?php

namespace App\Http\Controllers;

use App\Models\Measurement;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function measurement(Measurement $measurement)
    {
        $measurement->load(['room.ward', 'standard', 'user', 'verifier', 'points', 'instruments']);
        $pdf = Pdf::loadView('reports.measurement-pdf', compact('measurement'));
        return $pdf->stream("laporan-pengukuran-{$measurement->id}.pdf");
    }

    public function monthly(Request $request)
    {
        $month = $request->filled('month') ? Carbon::parse($request->input('month')) : now();
        $measurements = Measurement::with(['room.ward', 'user'])
            ->whereBetween('measured_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->where('workflow_status', '!=', 'rejected')
            ->orderBy('measured_at')
            ->get();

        $pdf = Pdf::loadView('reports.monthly-pdf', compact('measurements', 'month'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream("laporan-bulanan-{$month->format('Y-m')}.pdf");
    }
}
