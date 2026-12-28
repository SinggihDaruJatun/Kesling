<x-app-layout>
    <x-slot name="header">Edit Alat Ukur: {{ $instrument->name }}</x-slot>

    <form method="POST" action="{{ route('instruments.update', $instrument) }}" class="bg-white p-6 rounded-xl border border-slate-200 max-w-2xl space-y-4">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nama Alat</label>
                <input type="text" name="name" value="{{ old('name', $instrument->name) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tipe</label>
                <select name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                    @foreach(['lux_meter' => 'Lux Meter', 'thermohygrometer' => 'Thermohygrometer', 'sound_level_meter' => 'Sound Level Meter', 'anemometer' => 'Anemometer', 'airflow_hood' => 'Airflow Hood', 'differential_pressure' => 'Differential Pressure'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('type', $instrument->type) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Merek</label>
                <input type="text" name="brand" value="{{ old('brand', $instrument->brand) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nomor Seri</label>
                <input type="text" name="serial_number" value="{{ old('serial_number', $instrument->serial_number) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nomor Sertifikat</label>
                <input type="text" name="certificate_no" value="{{ old('certificate_no', $instrument->certificate_no) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div></div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Kalibrasi</label>
                <input type="date" name="calibration_date" value="{{ old('calibration_date', $instrument->calibration_date->format('Y-m-d')) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Jatuh Tempo Kalibrasi</label>
                <input type="date" name="calibration_due" value="{{ old('calibration_due', $instrument->calibration_due->format('Y-m-d')) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
        <div>
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $instrument->is_active))>
                <span>Aktif</span>
            </label>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">Perbarui</button>
            <a href="{{ route('instruments.index') }}" class="px-5 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm">Batal</a>
        </div>
    </form>
</x-app-layout>
