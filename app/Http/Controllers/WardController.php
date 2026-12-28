<?php

namespace App\Http\Controllers;

use App\Models\Ward;
use Illuminate\Http\Request;

class WardController extends Controller
{
    public function index()
    {
        $wards = Ward::withCount('rooms')->orderBy('name')->get();
        return view('wards.index', compact('wards'));
    }

    public function create()
    {
        return view('wards.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'        => ['required', 'string', 'max:20', 'unique:wards,code'],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);
        $ward = Ward::create($data);
        return redirect()->route('wards.show', $ward)->with('status', 'Bangsal berhasil ditambahkan.');
    }

    public function show(Ward $ward)
    {
        $ward->load(['standards' => fn ($q) => $q->orderByDesc('effective_from'), 'rooms']);
        return view('wards.show', compact('ward'));
    }

    public function edit(Ward $ward)
    {
        return view('wards.edit', compact('ward'));
    }

    public function update(Request $request, Ward $ward)
    {
        $data = $request->validate([
            'code'        => ['required', 'string', 'max:20', 'unique:wards,code,'.$ward->id],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active'   => ['boolean'],
        ]);
        $ward->update($data);
        return redirect()->route('wards.show', $ward)->with('status', 'Bangsal diperbarui.');
    }

    public function destroy(Ward $ward)
    {
        $ward->delete();
        return redirect()->route('wards.index')->with('status', 'Bangsal dihapus.');
    }
}
