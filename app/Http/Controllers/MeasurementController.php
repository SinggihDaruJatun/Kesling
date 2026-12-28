<?php

namespace App\Http\Controllers;

use App\Exports\MeasurementsExport;
use App\Http\Requests\StoreMeasurementRequest;
use App\Models\{Device, Instrument, Measurement, Room, Ward};
use App\Services\MeasurementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;

class MeasurementController extends Controller
{
    public function __construct(private MeasurementService $service) {}

    public function index(Request $request)
    {
        $query = Measurement::with(['room.ward', 'user', 'verifier']);

        if ($request->filled('ward_id')) {
            $query->whereHas('room', fn ($q) => $q->where('ward_id', $request->ward_id));
        }
        if ($request->filled('compliance_status')) {
            $query->where('compliance_status', $request->compliance_status);
        }
        if ($request->filled('workflow_status')) {
            $query->where('workflow_status', $request->workflow_status);
        }
        if ($request->filled('month')) {
            $month = \Carbon\Carbon::parse($request->month);
            $query->whereBetween('measured_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()]);
        }
        if ($request->filled('from')) {
            $query->whereDate('measured_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('measured_at', '<=', $request->to);
        }

        $measurements = $query->latest('measured_at')->paginate(20)->withQueryString();
        $wards = Ward::where('is_active', true)->orderBy('name')->get();

        return view('measurements.index', compact('measurements', 'wards'));
    }

    public function create()
    {
        Gate::authorize('create', Measurement::class);
        $wards = Ward::where('is_active', true)->orderBy('name')->get();
        $instruments = Instrument::where('is_active', true)->orderBy('name')->get();
        $devices = Device::where('is_active', true)->orderBy('type')->orderBy('name')->get();
        $standards = $wards->mapWithKeys(fn ($w) => [$w->id => \App\Models\WardStandard::activeFor($w->id, now())]);
        return view('measurements.create', compact('wards', 'instruments', 'devices', 'standards'));
    }

    public function store(StoreMeasurementRequest $request)
    {
        Gate::authorize('create', Measurement::class);

        $room = Room::with('ward')->findOrFail($request->validated('room_id'));
        $m = $this->service->create($room, $request->validated(), $request->user());

        foreach ($request->file('photos', []) as $photo) {
            $m->attachments()->create([
                'path'        => $photo->store("measurements/{$m->id}", 'public'),
                'uploaded_by' => $request->user()->id,
            ]);
        }

        return redirect()->route('measurements.show', $m)
            ->with('status', 'Pengukuran tersimpan. Status: '.$m->compliance_status->value);
    }

    public function show(Measurement $measurement)
    {
        $measurement->load(['room.ward', 'standard', 'user', 'verifier', 'points', 'instruments', 'attachments', 'correctiveAction']);
        return view('measurements.show', compact('measurement'));
    }

    public function edit(Measurement $measurement)
    {
        Gate::authorize('update', $measurement);
        $measurement->load(['room.ward', 'points', 'instruments']);
        $wards = Ward::where('is_active', true)->orderBy('name')->get();
        $instruments = Instrument::where('is_active', true)->orderBy('name')->get();
        $devices = Device::where('is_active', true)->orderBy('type')->orderBy('name')->get();
        return view('measurements.edit', compact('measurement', 'wards', 'instruments', 'devices'));
    }

    public function update(StoreMeasurementRequest $request, Measurement $measurement)
    {
        Gate::authorize('update', $measurement);
        $this->service->update($measurement, $request->validated());
        return redirect()->route('measurements.show', $measurement)->with('status', 'Data diperbarui.');
    }

    public function destroy(Measurement $measurement)
    {
        Gate::authorize('delete', $measurement);
        $measurement->delete();
        return redirect()->route('measurements.index')->with('status', 'Data pengukuran dihapus.');
    }

    public function verify(Measurement $measurement)
    {
        Gate::authorize('verify', $measurement);
        $this->service->verify($measurement, auth()->user());
        return back()->with('status', 'Data diverifikasi dan dikunci.');
    }

    public function reject(Request $request, Measurement $measurement)
    {
        Gate::authorize('verify', $measurement);
        $note = $request->validate(['review_note' => ['required', 'string', 'max:500']])['review_note'];
        $this->service->reject($measurement, auth()->user(), $note);
        return back()->with('status', 'Data dikembalikan ke petugas.');
    }

    public function export(Request $request)
    {
        return Excel::download(new MeasurementsExport($request->all()), 'pengukuran-lingkungan-rs.xlsx');
    }
}
