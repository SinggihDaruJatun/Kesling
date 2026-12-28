<?php

namespace App\Http\Controllers;

use App\Models\Instrument;
use Illuminate\Http\Request;

class InstrumentController extends Controller
{
    public function index()
    {
        $instruments = Instrument::orderBy('calibration_due')->paginate(20);
        return view('instruments.index', compact('instruments'));
    }

    public function create()
    {
        return view('instruments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'type'             => ['required', 'in:lux_meter,thermohygrometer,sound_level_meter,anemometer,airflow_hood,differential_pressure'],
            'brand'            => ['nullable', 'string', 'max:255'],
            'serial_number'    => ['required', 'string', 'max:255', 'unique:instruments,serial_number'],
            'certificate_no'   => ['nullable', 'string', 'max:255'],
            'calibration_date' => ['required', 'date'],
            'calibration_due'  => ['required', 'date', 'after_or_equal:calibration_date'],
        ]);
        Instrument::create($data);
        return redirect()->route('instruments.index')->with('status', 'Alat ukur ditambahkan.');
    }

    public function edit(Instrument $instrument)
    {
        return view('instruments.edit', compact('instrument'));
    }

    public function update(Request $request, Instrument $instrument)
    {
        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'type'             => ['required', 'in:lux_meter,thermohygrometer,sound_level_meter,anemometer,airflow_hood,differential_pressure'],
            'brand'            => ['nullable', 'string', 'max:255'],
            'serial_number'    => ['required', 'string', 'max:255', 'unique:instruments,serial_number,'.$instrument->id],
            'certificate_no'   => ['nullable', 'string', 'max:255'],
            'calibration_date' => ['required', 'date'],
            'calibration_due'  => ['required', 'date', 'after_or_equal:calibration_date'],
            'is_active'        => ['boolean'],
        ]);
        $instrument->update($data);
        return redirect()->route('instruments.index')->with('status', 'Alat ukur diperbarui.');
    }

    public function destroy(Instrument $instrument)
    {
        $instrument->delete();
        return redirect()->route('instruments.index')->with('status', 'Alat ukur dihapus.');
    }
}
