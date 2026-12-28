<x-app-layout>
    <x-slot name="header">Tindak Lanjut (Corrective Actions)</x-slot>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="p-3">Ruangan</th>
                    <th class="p-3">Keterangan</th>
                    <th class="p-3">Tenggat</th>
                    <th class="p-3">PIC</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($actions as $act)
                    <tr>
                        <td class="p-3 font-medium"><a href="{{ route('measurements.show', $act->measurement_id) }}" class="text-teal-700 hover:underline">{{ $act->measurement->room->ward->code }} - {{ $act->measurement->room->name }}</a></td>
                        <td class="p-3">{{ $act->description }}</td>
                        <td class="p-3 {{ $act->due_date->isPast() && $act->status !== 'done' ? 'text-rose-600 font-semibold' : '' }}">{{ $act->due_date->format('d/m/Y') }}</td>
                        <td class="p-3">{{ $act->pic?->name ?? '-' }}</td>
                        <td class="p-3 uppercase text-xs font-semibold">{{ $act->status }}</td>
                        <td class="p-3">
                            @if(auth()->user()->hasRole(\App\Enums\UserRole::Petugas, \App\Enums\UserRole::Verifikator, \App\Enums\UserRole::Admin))
                                <form method="POST" action="{{ route('corrective-actions.update', $act) }}" class="flex gap-2">
                                    @csrf @method('PATCH')
                                    <select name="status" class="rounded border-slate-300 text-xs">
                                        <option value="open" @selected($act->status === 'open')>Open</option>
                                        <option value="in_progress" @selected($act->status === 'in_progress')>In Progress</option>
                                        <option value="done" @selected($act->status === 'done')>Done</option>
                                    </select>
                                    <button type="submit" class="px-2 py-1 bg-teal-600 text-white rounded text-xs">Simpan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-slate-500">Tidak ada tindak lanjut.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $actions->links() }}</div>
    </div>
</x-app-layout>
