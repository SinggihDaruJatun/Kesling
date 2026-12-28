<x-app-layout>
    <x-slot name="header">Detail Pengukuran #{{ $measurement->id }}</x-slot>

    <div class="bg-white p-6 rounded-xl border border-slate-200 max-w-4xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b pb-4">
            <div>
                <h2 class="text-lg font-bold">{{ $measurement->room->ward->name }} - {{ $measurement->room->name }}</h2>
                <p class="text-sm text-slate-500">Diukur: {{ $measurement->measured_at->format('d/m/Y H:i') }} oleh {{ $measurement->user->name }} | Volume: {{ $measurement->room_volume_m3 }} m3</p>
            </div>
            <div class="flex items-center gap-2">
                @can('update', $measurement)
                    <a href="{{ route('measurements.edit', $measurement) }}" class="px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-medium hover:bg-amber-600">Edit Data</a>
                @endcan
                <a href="{{ route('measurements.pdf', $measurement) }}" target="_blank" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Cetak PDF</a>
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    {{ $measurement->compliance_status->value === 'MS' ? 'bg-emerald-100 text-emerald-700' : ($measurement->compliance_status->value === 'TMS' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                    {{ $measurement->compliance_status->value }} ({{ strtoupper($measurement->workflow_status->value) }})
                </span>
            </div>
        </div>

        @if($measurement->workflow_status->value === 'rejected' && $measurement->review_note)
            <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <strong>Catatan Penolakan:</strong> {{ $measurement->review_note }}
            </div>
        @endif

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
            @foreach([
                ['Pencahayaan', $measurement->lux_value.' Lux', $measurement->lux_status],
                ['Suhu', $measurement->temp_value.' °C', $measurement->temp_status],
                ['Kelembaban', $measurement->humidity_value.' % RH', $measurement->humidity_status],
                ['Kebisingan', $measurement->noise_value.' dBA', $measurement->noise_status],
                ['ACH', $measurement->ach_value.' /jam', $measurement->ach_status],
            ] as [$label, $val, $st])
                <div class="p-3 rounded-lg border border-slate-200">
                    <div class="text-xs text-slate-500">{{ $label }}</div>
                    <div class="font-semibold text-base mt-0.5">{{ $val ?: '-' }}</div>
                    <div class="text-xs mt-1 font-semibold {{ $st->value === 'FAIL' ? 'text-rose-600' : ($st->value === 'PASS' ? 'text-teal-600' : 'text-amber-600') }}">{{ $st->value }}</div>
                </div>
            @endforeach
        </div>

        @can('verify', $measurement)
            <div class="border-t pt-4 flex flex-wrap gap-4 items-end">
                <form method="POST" action="{{ route('measurements.verify', $measurement) }}">
                    @csrf
                    <button type="submit" class="px-5 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium">Verifikasi &amp; Kunci</button>
                </form>
                <form method="POST" action="{{ route('measurements.reject', $measurement) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="review_note" required placeholder="Catatan penolakan..." class="rounded-lg border-slate-300 text-sm">
                    <button type="submit" class="px-4 py-2 bg-rose-600 text-white rounded-lg text-sm font-medium">Tolak</button>
                </form>
            </div>
        @endcan
    </div>
</x-app-layout>
