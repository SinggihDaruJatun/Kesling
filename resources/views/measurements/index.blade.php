<x-app-layout>
    <x-slot name="header">Data Pengukuran</x-slot>

    <div class="bg-white p-4 rounded-xl border border-slate-200 mb-4 flex flex-wrap gap-3 items-end justify-between">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Bangsal</label>
                <select name="ward_id" class="rounded-lg border-slate-300 text-sm">
                    <option value="">Semua</option>
                    @foreach($wards as $w)
                        <option value="{{ $w->id }}" @selected(request('ward_id') == $w->id)>{{ $w->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Kepatuhan</label>
                <select name="compliance_status" class="rounded-lg border-slate-300 text-sm">
                    <option value="">Semua</option>
                    <option value="MS" @selected(request('compliance_status') === 'MS')>MS</option>
                    <option value="TMS" @selected(request('compliance_status') === 'TMS')>TMS</option>
                    <option value="INCOMPLETE" @selected(request('compliance_status') === 'INCOMPLETE')>INCOMPLETE</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Alur</label>
                <select name="workflow_status" class="rounded-lg border-slate-300 text-sm">
                    <option value="">Semua</option>
                    <option value="submitted" @selected(request('workflow_status') === 'submitted')>Submitted</option>
                    <option value="verified" @selected(request('workflow_status') === 'verified')>Verified</option>
                    <option value="rejected" @selected(request('workflow_status') === 'rejected')>Rejected</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Bulan</label>
                <input type="month" name="month" value="{{ request('month') }}" class="rounded-lg border-slate-300 text-sm">
            </div>
            <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm">Filter</button>
        </form>

        @if(auth()->user()->hasRole(\App\Enums\UserRole::Admin, \App\Enums\UserRole::Verifikator, \App\Enums\UserRole::Manajemen))
            <a href="{{ route('measurements.export', request()->query()) }}" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Ekspor Excel</a>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Bangsal / Kamar</th>
                    <th class="p-3">Petugas</th>
                    <th class="p-3">Kepatuhan</th>
                    <th class="p-3">Alur</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($measurements as $m)
                    <tr>
                        <td class="p-3">{{ $m->measured_at->format('d/m/Y H:i') }}</td>
                        <td class="p-3 font-medium">{{ $m->room->ward->name }} - {{ $m->room->name }}</td>
                        <td class="p-3">{{ $m->user->name }}</td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                {{ $m->compliance_status->value === 'MS' ? 'bg-emerald-100 text-emerald-700' : ($m->compliance_status->value === 'TMS' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $m->compliance_status->value }}
                            </span>
                        </td>
                        <td class="p-3 text-xs uppercase">{{ $m->workflow_status->value }}</td>
                        <td class="p-3 flex items-center gap-3">
                            <a href="{{ route('measurements.show', $m) }}" class="text-teal-600 hover:underline">Detail</a>
                            @can('delete', $m)
                                <form method="POST" action="{{ route('measurements.destroy', $m) }}" onsubmit="return confirm('Hapus data pengukuran ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-slate-500">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $measurements->links() }}</div>
    </div>
</x-app-layout>
