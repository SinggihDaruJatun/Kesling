<x-app-layout>
    <x-slot name="header">Bangsal: {{ $ward->name }}</x-slot>

    <div class="space-y-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200 overflow-x-auto">
            <h2 class="font-semibold mb-3">Riwayat Versi Baku Mutu</h2>
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50">
                    <tr><th class="p-2">Berlaku</th><th class="p-2">Lux</th><th class="p-2">Suhu</th><th class="p-2">RH</th><th class="p-2">Bising</th><th class="p-2">ACH</th><th class="p-2">Tekanan (Pa)</th><th class="p-2">Referensi</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($ward->standards as $s)
                        <tr>
                            <td class="p-2">{{ $s->effective_from->format('d/m/Y') }} - {{ $s->effective_to?->format('d/m/Y') ?? 'Sekarang' }}</td>
                            <td class="p-2">{{ $s->min_lux }}-{{ $s->max_lux }}</td>
                            <td class="p-2">{{ $s->min_temp }}-{{ $s->max_temp }}</td>
                            <td class="p-2">{{ $s->min_humidity }}-{{ $s->max_humidity }}</td>
                            <td class="p-2">&le; {{ $s->max_noise }}</td>
                            <td class="p-2">{{ $s->min_ach }}{{ $s->max_ach ? '-'.$s->max_ach : '+' }}</td>
                            <td class="p-2">{{ $s->requiresPressure() ? ($s->min_pressure_pa ?? '-').' s/d '.($s->max_pressure_pa ?? '-') : 'Tidak wajib' }}</td>
                            <td class="p-2">{{ $s->reference ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="p-3 text-center text-slate-500">Belum ada standar baku mutu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h2 class="font-semibold mb-3">Terbitkan Versi Standar Baku Mutu Baru</h2>
            <form method="POST" action="{{ route('wards.standards.store', $ward) }}" class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                @csrf
                <div><label class="block text-xs text-slate-500 mb-1">Berlaku Mulai</label><input type="date" name="effective_from" value="{{ old('effective_from', now()->format('Y-m-d')) }}" required class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Min Lux</label><input type="number" step="0.01" name="min_lux" value="{{ old('min_lux') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Max Lux</label><input type="number" step="0.01" name="max_lux" value="{{ old('max_lux') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Max Bising (dBA)</label><input type="number" step="0.01" name="max_noise" value="{{ old('max_noise') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Min Suhu (&deg;C)</label><input type="number" step="0.01" name="min_temp" value="{{ old('min_temp') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Max Suhu (&deg;C)</label><input type="number" step="0.01" name="max_temp" value="{{ old('max_temp') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Min RH (%)</label><input type="number" step="0.01" name="min_humidity" value="{{ old('min_humidity') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Max RH (%)</label><input type="number" step="0.01" name="max_humidity" value="{{ old('max_humidity') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Min ACH</label><input type="number" step="0.01" name="min_ach" value="{{ old('min_ach') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Max ACH</label><input type="number" step="0.01" name="max_ach" value="{{ old('max_ach') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Min Tekanan (Pa)</label><input type="number" step="0.01" name="min_pressure_pa" value="{{ old('min_pressure_pa') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div><label class="block text-xs text-slate-500 mb-1">Max Tekanan (Pa)</label><input type="number" step="0.01" name="max_pressure_pa" value="{{ old('max_pressure_pa') }}" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div class="col-span-2 md:col-span-4"><label class="block text-xs text-slate-500 mb-1">Referensi</label><input type="text" name="reference" value="{{ old('reference') }}" placeholder="Mis. Permenkes No. 2 Tahun 2023" class="w-full rounded-lg border-slate-300 text-sm"></div>
                <div class="col-span-2 md:col-span-4 pt-2">
                    <button type="submit" class="px-5 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">Terbitkan Versi Baru</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
