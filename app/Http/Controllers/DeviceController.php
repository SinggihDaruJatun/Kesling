<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::orderBy('type')->orderBy('name')->paginate(20);
        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateDevice($request);
        $data['area_m2'] = $this->calculateArea($data);
        Device::create($data);

        return redirect()->route('devices.index')->with('status', 'Perangkat berhasil ditambahkan.');
    }

    public function edit(Device $device)
    {
        return view('devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $data = $this->validateDevice($request, true);
        $data['area_m2'] = $this->calculateArea($data);
        $device->update($data);

        return redirect()->route('devices.index')->with('status', 'Perangkat diperbarui.');
    }

    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route('devices.index')->with('status', 'Perangkat dihapus.');
    }

    private function validateDevice(Request $request, bool $withActive = false): array
    {
        $rules = [
            'name'     => ['required', 'string', 'max:255'],
            'type'     => ['required', 'in:AC,Exhaust,Kipas Angin'],
            'length_m' => ['nullable', 'numeric', 'min:0'],
            'width_m'  => ['nullable', 'numeric', 'min:0'],
            'radius_m' => ['nullable', 'numeric', 'min:0'],
        ];
        if ($withActive) {
            $rules['is_active'] = ['boolean'];
        }
        return $request->validate($rules);
    }

    private function calculateArea(array $data): float
    {
        $rad = (float) ($data['radius_m'] ?? 0);
        if ($rad > 0) {
            return round(pi() * $rad * $rad, 4);
        }
        return round((float) ($data['length_m'] ?? 0) * (float) ($data['width_m'] ?? 0), 4);
    }
}
