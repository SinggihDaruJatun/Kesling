<x-app-layout>
    <x-slot name="header">Edit Pengukuran #{{ $measurement->id }}</x-slot>

    @php
        $luxPts = $measurement->points->where('parameter', 'lux')->pluck('value')->values()->all();
        if (empty($luxPts)) $luxPts = [$measurement->lux_value ?? ''];

        $airPts = $measurement->points->where('parameter', 'airflow')->map(fn ($p) => [
            'id'          => $p->id,
            'velocities'  => $p->velocities ?? [$p->value],
            'device_type' => $p->device_type ?? 'ac',
            'length_m'    => $p->length_m ?? '',
            'width_m'     => $p->width_m ?? '',
            'radius_m'    => $p->radius_m ?? '',
        ])->values()->all();
        if (empty($airPts)) $airPts = [['device_type' => 'ac', 'velocities' => [''], 'length_m' => '', 'width_m' => '', 'radius_m' => '']];

        $hasLegacyAirflow = in_array($measurement->airflow_unit, ['m3h', 'cfm'], true)
            || ($measurement->airflow_unit === 'points' && $measurement->points->where('parameter', 'airflow')->contains(fn ($point) => ! $point->device_type));
    @endphp

    <form method="POST" action="{{ route('measurements.update', $measurement) }}" enctype="multipart/form-data"
          class="bg-white p-6 rounded-xl border border-slate-200 max-w-4xl space-y-6"
          x-data="{
              luxPoints: {{ json_encode(old('lux_points', $luxPts)) }},
              airflowUnit: '{{ old('airflow_unit', $hasLegacyAirflow ? 'legacy' : ($measurement->airflow_unit ?? '')) }}',
              airflowPoints: {{ Illuminate\Support\Js::from(old('airflow_points', $airPts)) }},
              volume: {{ (float) $measurement->room->volume }},
              averageVelocity(point) {
                  const readings = (point.velocities || []).filter(v => v !== '' && v !== null && Number.isFinite(Number(v))).map(Number);
                  return readings.length ? readings.reduce((sum, v) => sum + v, 0) / readings.length : 0;
              },
              previewAirflowM3h() {
                  if (this.airflowUnit === 'points') {
                      return this.airflowPoints.reduce((sum, p) => {
                          const area = p.device_type === 'fan'
                              ? Math.PI * Math.pow(parseFloat(p.radius_m) || 0, 2)
                              : (parseFloat(p.length_m) || 0) * (parseFloat(p.width_m) || 0);
                          return sum + this.averageVelocity(p) * area * 3600;
                      }, 0);
                  }
                  return 0;
              },
              previewAch() {
                  const q = this.previewAirflowM3h();
                  return this.volume > 0 ? (q / this.volume).toFixed(2) : '-';
              }
          }">
        @csrf @method('PUT')
        <input type="hidden" name="ward_id" value="{{ $measurement->room->ward_id }}">
        <input type="hidden" name="room_id" value="{{ $measurement->room_id }}">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Bangsal</label>
                <input type="text" value="{{ $measurement->room->ward->name }}" disabled class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kamar</label>
                <input type="text" value="{{ $measurement->room->room_code }} - {{ $measurement->room->name }} ({{ $measurement->room->volume }} m3)" disabled class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Waktu Pengukuran</label>
                <input type="datetime-local" name="measured_at" value="{{ old('measured_at', $measurement->measured_at->format('Y-m-d\TH:i')) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-2">
                <label class="text-sm font-medium">Pencahayaan (Lux - Multi Titik)</label>
                <button type="button" @click="luxPoints.push('')" class="text-xs text-teal-600 hover:underline">+ Tambah Titik</button>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                <template x-for="(pt, idx) in luxPoints" :key="idx">
                    <input type="number" step="0.01" name="lux_points[]" x-model="luxPoints[idx]" :placeholder="`Titik ${idx+1} (Lux)`" class="rounded-lg border-slate-300 text-sm">
                </template>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Suhu (&deg;C)</label>
                <input type="number" step="0.01" name="temp_value" value="{{ old('temp_value', $measurement->temp_value) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kelembaban (% RH)</label>
                <input type="number" step="0.01" name="humidity_value" value="{{ old('humidity_value', $measurement->humidity_value) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kebisingan (dBA)</label>
                <input type="number" step="0.01" name="noise_value" value="{{ old('noise_value', $measurement->noise_value) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>

        <div class="border-t pt-4">
            <label class="block text-sm font-medium mb-2">Airflow / Pertukaran Udara (ACH)</label>
            <select name="airflow_unit" x-model="airflowUnit" class="rounded-lg border-slate-300 text-sm mb-3">
                <option value="">-- Tidak Diukur --</option>
                @if($hasLegacyAirflow)
                    <option value="legacy">Pertahankan data airflow lama</option>
                @endif
                <option value="points">Anemometer (Kecepatan × Luas Penampang)</option>
            </select>

            @if($hasLegacyAirflow)
                <p class="mb-3 text-sm text-amber-700">Data airflow lama akan dipertahankan. Untuk menggantinya, pilih anemometer dan masukkan data perangkat.</p>
            @endif

            @include('measurements.partials.airflow-points')

            <div x-show="airflowUnit === 'points'" class="mt-3 p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm flex flex-wrap gap-6">
                <div>Debit: <strong x-text="previewAirflowM3h().toFixed(2) + ' m3/jam'"></strong></div>
                <div>Volume Kamar: <strong x-text="volume + ' m3'"></strong></div>
                <div>Pratinjau ACH: <strong class="text-teal-700" x-text="previewAch() + ' /jam'"></strong></div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Catatan</label>
            <textarea name="notes" rows="2" class="w-full rounded-lg border-slate-300 text-sm">{{ old('notes', $measurement->notes) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-teal-600 text-white rounded-lg font-medium hover:bg-teal-700">Simpan Perubahan</button>
            <a href="{{ route('measurements.show', $measurement) }}" class="px-6 py-2.5 bg-slate-100 text-slate-700 rounded-lg font-medium">Batal</a>
        </div>
    </form>
</x-app-layout>
