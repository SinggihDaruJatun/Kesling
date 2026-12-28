<x-app-layout>
    <x-slot name="header">Input Pengukuran Lingkungan</x-slot>

    <style>
        .measurement-form input:not([type="hidden"]):not([type="file"]),
        .measurement-form select,
        .measurement-form textarea {
            padding: 0.7rem 0.85rem;
            border-width: 1px;
            min-height: 2.75rem;
        }
        html.dark .measurement-form .bg-teal-50 { background-color: #134e4a; }
        html.dark .measurement-form .text-teal-700,
        html.dark .measurement-form .text-teal-600 { color: #5eead4; }
    </style>

    <form method="POST" action="{{ route('measurements.store') }}" enctype="multipart/form-data"
          class="measurement-form max-w-5xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
          x-data="{
              wardId: '{{ old('ward_id') }}',
              roomId: '{{ old('room_id') }}',
              rooms: [],
              standards: {{ Illuminate\Support\Js::from($standards) }},
              devices: {{ Illuminate\Support\Js::from($devices) }},
              std() { return this.standards[this.wardId] || null; },
              applyDevice(idx, devId) {
                  const d = this.devices.find(x => String(x.id) === String(devId));
                  if (!d) return;
                  const typeMap = { 'AC': 'ac', 'Exhaust': 'exhaust', 'Kipas Angin': 'fan' };
                  this.airflowPoints[idx].device_type = typeMap[d.type] || 'ac';
                  this.airflowPoints[idx].length_m = d.length_m ?? '';
                  this.airflowPoints[idx].width_m = d.width_m ?? '';
                  this.airflowPoints[idx].radius_m = d.radius_m ?? '';
              },
              luxPoints: [''],
              airflowUnit: '{{ old('airflow_unit', '') }}',
              airflowPoints: {{ Illuminate\Support\Js::from(old('airflow_points', [['device_type' => 'ac', 'velocities' => [''], 'length_m' => '', 'width_m' => '', 'radius_m' => '']])) }},
              async loadRooms() {
                  if (!this.wardId) { this.rooms = []; return; }
                  const res = await fetch(`/api/wards/${this.wardId}/rooms`);
                  this.rooms = await res.json();
              },
              selectedVolume() {
                  const r = this.rooms.find(rm => rm.id == this.roomId);
                  return r ? parseFloat(r.volume) : 0;
              },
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
                  const vol = this.selectedVolume();
                  const q = this.previewAirflowM3h();
                  return vol > 0 ? (q / vol).toFixed(2) : '-';
              }
          }" x-init="if(wardId) loadRooms()">
        @csrf

        <div class="border-b border-slate-200 px-5 py-6 sm:px-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-teal-600">Formulir pengukuran</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-800">Data lingkungan ruangan</h2>
                    <p class="mt-1 text-sm text-slate-500">Lengkapi lokasi dan hasil pengukuran sesuai kondisi di lapangan.</p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">Pengukuran baru</span>
            </div>
        </div>

        <div class="space-y-8 px-5 py-6 sm:px-8 sm:py-8">
        <section class="space-y-4">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-sm font-semibold text-teal-700">01</span>
                <div><h3 class="font-semibold text-slate-800">Lokasi &amp; waktu</h3><p class="text-sm text-slate-500">Tentukan ruangan dan waktu pengambilan data.</p></div>
            </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="ward-id" class="block text-sm font-medium mb-1">Bangsal</label>
                <select id="ward-id" name="ward_id" x-model="wardId" @change="loadRooms()" required class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">-- Pilih Bangsal --</option>
                    @foreach($wards as $w)
                        <option value="{{ $w->id }}">{{ $w->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="room-id" class="block text-sm font-medium mb-1">Kamar</label>
                <select id="room-id" name="room_id" x-model="roomId" required class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">-- Pilih Kamar --</option>
                    <template x-for="r in rooms" :key="r.id">
                        <option :value="r.id" x-text="`${r.room_code} - ${r.name} (${r.volume} m3)`"></option>
                    </template>
                </select>
            </div>
            <div>
                <label for="measured-at" class="block text-sm font-medium mb-1">Waktu Pengukuran</label>
                <input id="measured-at" type="datetime-local" name="measured_at" value="{{ old('measured_at', now()->format('Y-m-d\TH:i')) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
        </section>

        <section class="space-y-5 border-t border-slate-200 pt-7">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-sm font-semibold text-teal-700">02</span>
                <div><h3 class="font-semibold text-slate-800">Hasil pengukuran</h3><p class="text-sm text-slate-500">Masukkan nilai sesuai parameter yang diukur.</p></div>
            </div>
        <div>
            <div class="flex flex-wrap items-center justify-between gap-3 mb-2">
                <label class="text-sm font-medium">Pencahayaan (Lux - Multi Titik) <span x-show="std()" class="text-xs font-normal text-teal-600" x-text="`[Standar: ${std()?.min_lux ?? '-'} - ${std()?.max_lux ?? '-'} Lux]`"></span></label>
                <button type="button" @click="luxPoints.push('')" class="text-xs text-teal-600 hover:underline">+ Tambah Titik</button>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                <template x-for="(pt, idx) in luxPoints" :key="idx">
                    <input type="number" step="0.01" name="lux_points[]" x-model="luxPoints[idx]" :placeholder="`Titik ${idx+1} (Lux)`" class="rounded-lg border-slate-300 text-sm">
                </template>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label class="block text-sm font-medium mb-1">Suhu (&deg;C) <span x-show="std()" class="block text-xs font-normal text-teal-600" x-text="`Standar: ${std()?.min_temp ?? '-'} - ${std()?.max_temp ?? '-'} °C`"></span></label>
                <input type="number" step="0.01" name="temp_value" value="{{ old('temp_value') }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kelembaban (% RH) <span x-show="std()" class="block text-xs font-normal text-teal-600" x-text="`Standar: ${std()?.min_humidity ?? '-'} - ${std()?.max_humidity ?? '-'} %`"></span></label>
                <input type="number" step="0.01" name="humidity_value" value="{{ old('humidity_value') }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kebisingan (dBA) <span x-show="std()" class="block text-xs font-normal text-teal-600" x-text="`Maks: ${std()?.max_noise ?? '-'} dBA`"></span></label>
                <input type="number" step="0.01" name="noise_value" value="{{ old('noise_value') }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>

        </section>

        <section class="space-y-4 border-t border-slate-200 pt-7">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-sm font-semibold text-teal-700">03</span>
                <div><h3 class="font-semibold text-slate-800">Pertukaran udara</h3><p class="text-sm text-slate-500">Pilih metode pengukuran airflow jika tersedia.</p></div>
            </div>
            <label for="airflow-unit" class="block text-sm font-medium mb-2">Airflow / Pertukaran Udara (ACH) <span x-show="std()" class="text-xs font-normal text-teal-600" x-text="`[Standar: ${std()?.min_ach ?? '-'}${std()?.max_ach ? ' - ' + std()?.max_ach : '+'} /jam]`"></span></label>
            <select id="airflow-unit" name="airflow_unit" x-model="airflowUnit" class="w-full md:max-w-md rounded-lg border-slate-300 text-sm mb-3">
                <option value="">-- Tidak Diukur --</option>
                <option value="points">Anemometer (Kecepatan × Luas Penampang)</option>
            </select>

            @include('measurements.partials.airflow-points')

            <div x-show="airflowUnit !== ''" class="grid grid-cols-1 gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:grid-cols-3">
                <div><p class="text-xs text-slate-500">Debit udara</p><strong class="mt-1 block text-sm text-slate-800" x-text="previewAirflowM3h().toFixed(2) + ' m³/jam'"></strong></div>
                <div><p class="text-xs text-slate-500">Volume kamar</p><strong class="mt-1 block text-sm text-slate-800" x-text="(selectedVolume() || '-') + ' m³'"></strong></div>
                <div><p class="text-xs text-slate-500">Pratinjau ACH</p><strong class="mt-1 block text-sm text-teal-600" x-text="previewAch() + ' /jam'"></strong></div>
            </div>
        </section>

        <section class="space-y-4 border-t border-slate-200 pt-7">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-sm font-semibold text-teal-700">04</span>
                <div><h3 class="font-semibold text-slate-800">Dokumentasi</h3><p class="text-sm text-slate-500">Tambahkan foto dan catatan pendukung jika diperlukan.</p></div>
            </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="photos" class="block text-sm font-medium mb-1">Foto Bukti</label>
                <input id="photos" type="file" name="photos[]" multiple accept="image/*" class="w-full rounded-lg border border-dashed border-slate-300 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700">
                <p class="mt-2 text-xs text-slate-500">Pilih satu atau beberapa foto, maksimal 4 MB per foto.</p>
            </div>
            <div>
                <label for="notes" class="block text-sm font-medium mb-1">Catatan</label>
                <textarea id="notes" name="notes" rows="2" class="w-full rounded-lg border-slate-300 text-sm">{{ old('notes') }}</textarea>
            </div>
        </div>
        </section>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-200 bg-slate-50 px-5 py-5 sm:px-8">
            <p class="text-xs text-slate-500">Periksa kembali data sebelum menyimpan.</p>
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-teal-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">Simpan Pengukuran</button>
        </div>
    </form>
</x-app-layout>
