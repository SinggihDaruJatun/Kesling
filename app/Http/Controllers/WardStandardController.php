<?php

namespace App\Http\Controllers;

use App\Models\Ward;
use App\Services\StandardVersioner;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WardStandardController extends Controller
{
    public function store(Request $request, Ward $ward, StandardVersioner $versioner)
    {
        $data = $request->validate([
            'min_lux'         => ['nullable', 'numeric', 'min:0'],
            'max_lux'         => ['nullable', 'numeric', 'min:0'],
            'min_temp'        => ['nullable', 'numeric'],
            'max_temp'        => ['nullable', 'numeric'],
            'min_humidity'    => ['nullable', 'numeric', 'between:0,100'],
            'max_humidity'    => ['nullable', 'numeric', 'between:0,100'],
            'max_noise'       => ['nullable', 'numeric', 'min:0'],
            'min_ach'         => ['nullable', 'numeric', 'min:0'],
            'max_ach'         => ['nullable', 'numeric', 'min:0'],
            'min_pressure_pa' => ['nullable', 'numeric'],
            'max_pressure_pa' => ['nullable', 'numeric'],
            'reference'       => ['nullable', 'string', 'max:255'],
            'effective_from'  => ['required', 'date'],
        ]);

        $effectiveFrom = Carbon::parse($data['effective_from']);
        unset($data['effective_from']);

        $versioner->publish($ward, $data, $effectiveFrom, $request->user());

        return redirect()->route('wards.show', $ward)->with('status', 'Versi standar baku mutu baru diterbitkan.');
    }
}
