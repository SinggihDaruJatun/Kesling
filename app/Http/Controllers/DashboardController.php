<?php

namespace App\Http\Controllers;

use App\Enums\WorkflowStatus;
use App\Models\{Measurement, Ward};
use App\Services\DashboardService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard) {}

    public function index(Request $request)
    {
        $month = $request->filled('month') ? Carbon::parse($request->input('month')) : now();
        $kpis = $this->dashboard->kpis($month);
        $wards = Ward::where('is_active', true)->orderBy('name')->get();

        $recent = Measurement::with(['room.ward', 'user'])
            ->latest('measured_at')
            ->limit(15)
            ->get();

        $alerts = Measurement::with(['room.ward'])
            ->where('compliance_status', 'TMS')
            ->where('workflow_status', '!=', WorkflowStatus::Rejected->value)
            ->latest('measured_at')
            ->limit(6)
            ->get();

        return view('dashboard', compact('kpis', 'wards', 'recent', 'alerts', 'month'));
    }

    public function chartData(Request $request)
    {
        $month = $request->filled('month') ? Carbon::parse($request->input('month')) : now();
        return response()->json($this->dashboard->averagesPerWard($month));
    }
}
