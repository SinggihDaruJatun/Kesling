<?php

namespace App\Http\Controllers;

use App\Models\{Room, Ward};
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function getByWard(Ward $ward)
    {
        return response()->json(
            $ward->rooms()->where('is_active', true)->orderBy('name')->get(['id', 'room_code', 'name', 'volume'])
        );
    }

    public function index()
    {
        $rooms = Room::with('ward')->orderBy('room_code')->paginate(20);
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        $wards = Ward::where('is_active', true)->orderBy('name')->get();
        return view('rooms.create', compact('wards'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ward_id'   => ['required', 'exists:wards,id'],
            'name'      => ['required', 'string', 'max:255'],
            'building'  => ['nullable', 'string', 'max:50'],
            'floor'     => ['nullable', 'string', 'max:20'],
            'length'    => ['required', 'numeric', 'gt:0'],
            'width'     => ['required', 'numeric', 'gt:0'],
            'height'    => ['required', 'numeric', 'gt:0'],
        ]);

        $ward = Ward::findOrFail($data['ward_id']);
        $next = Room::withTrashed()->where('ward_id', $ward->id)->count() + 1;
        do {
            $code = sprintf('%s-%03d', strtoupper($ward->code), $next++);
        } while (Room::withTrashed()->where('room_code', $code)->exists());

        $data['room_code'] = $code;
        Room::create($data);

        return redirect()->route('rooms.index')->with('status', "Kamar berhasil ditambahkan ({$code}).");
    }

    public function edit(Room $room)
    {
        $wards = Ward::where('is_active', true)->orderBy('name')->get();
        return view('rooms.edit', compact('room', 'wards'));
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate([
            'ward_id'   => ['required', 'exists:wards,id'],
            'room_code' => ['required', 'string', 'max:30', 'unique:rooms,room_code,'.$room->id],
            'name'      => ['required', 'string', 'max:255'],
            'building'  => ['nullable', 'string', 'max:50'],
            'floor'     => ['nullable', 'string', 'max:20'],
            'length'    => ['required', 'numeric', 'gt:0'],
            'width'     => ['required', 'numeric', 'gt:0'],
            'height'    => ['required', 'numeric', 'gt:0'],
            'is_active' => ['boolean'],
        ]);
        $room->update($data);
        return redirect()->route('rooms.index')->with('status', 'Kamar diperbarui.');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('status', 'Kamar dihapus.');
    }
}
