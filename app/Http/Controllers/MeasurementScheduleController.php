<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\{MeasurementSchedule, Room, User};
use Illuminate\Http\Request;

class MeasurementScheduleController extends Controller
{
    public function index()
    {
        $schedules = MeasurementSchedule::with(['room.ward', 'assignedUser'])->orderBy('next_due_date')->paginate(20);
        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $rooms = Room::with('ward')->where('is_active', true)->orderBy('name')->get();
        $users = User::where('role', UserRole::Petugas)->where('is_active', true)->orderBy('name')->get();
        return view('schedules.create', compact('rooms', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id'          => ['required', 'exists:rooms,id', 'unique:measurement_schedules,room_id'],
            'frequency_months' => ['required', 'integer', 'min:1', 'max:12'],
            'next_due_date'    => ['required', 'date'],
            'assigned_user_id' => ['nullable', 'exists:users,id'],
        ]);
        MeasurementSchedule::create($data);
        return redirect()->route('schedules.index')->with('status', 'Jadwal pengukuran ditambahkan.');
    }

    public function edit(MeasurementSchedule $schedule)
    {
        $rooms = Room::with('ward')->where('is_active', true)->orderBy('name')->get();
        $users = User::where('role', UserRole::Petugas)->where('is_active', true)->orderBy('name')->get();
        return view('schedules.edit', compact('schedule', 'rooms', 'users'));
    }

    public function update(Request $request, MeasurementSchedule $schedule)
    {
        $data = $request->validate([
            'frequency_months' => ['required', 'integer', 'min:1', 'max:12'],
            'next_due_date'    => ['required', 'date'],
            'assigned_user_id' => ['nullable', 'exists:users,id'],
            'is_active'        => ['boolean'],
        ]);
        $schedule->update($data);
        return redirect()->route('schedules.index')->with('status', 'Jadwal pengukuran diperbarui.');
    }

    public function destroy(MeasurementSchedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('status', 'Jadwal dihapus.');
    }
}
