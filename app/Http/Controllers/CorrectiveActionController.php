<?php

namespace App\Http\Controllers;

use App\Models\{CorrectiveAction, User};
use Illuminate\Http\Request;

class CorrectiveActionController extends Controller
{
    public function index(Request $request)
    {
        $query = CorrectiveAction::with(['measurement.room.ward', 'pic', 'remeasurement']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $actions = $query->orderBy('due_date')->paginate(20)->withQueryString();
        $pics = User::where('is_active', true)->orderBy('name')->get();

        return view('corrective-actions.index', compact('actions', 'pics'));
    }

    public function update(Request $request, CorrectiveAction $correctiveAction)
    {
        $data = $request->validate([
            'status'           => ['required', 'in:open,in_progress,done'],
            'pic_user_id'      => ['nullable', 'exists:users,id'],
            'remeasurement_id' => ['nullable', 'exists:measurements,id'],
            'description'      => ['nullable', 'string', 'max:2000'],
        ]);

        if ($data['status'] === 'done' && ! $correctiveAction->completed_at) {
            $data['completed_at'] = now();
        }

        $correctiveAction->update(array_filter($data, fn ($v) => $v !== null));

        return back()->with('status', 'Tindak lanjut diperbarui.');
    }
}
