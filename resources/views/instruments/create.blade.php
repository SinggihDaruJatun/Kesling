<x-app-layout>
    <x-slot name="header">Tambah Alat Ukur</x-slot>

    <form method="POST" action="{{ route('instruments.store') }}" class="bg-white p-6 rounded-xl border border-slate-200 max-w-2xl space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nama Alat</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tipe</label>
                <select name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="lux_meter" @selected(old('type') === 'lux_meter')>Lux Meter</option>
                    <option value="thermohygrometer" @selected(old('type') === 'thermohygrometer')>Thermohygrometer</option>
                    <option value="sound_level_meter" @selected(old('type') === 'sound_level_meter')>Sound Level Meter</option>
                    <option value="anemometer" @selected(old('type') === 'anemometer')>Anemometer</option>
                    <option value="airflow_hood" @selected(old('type') === 'airflow_hood')>Airflow Hood</option>
                    <option value="differential_pressure" @selected(old('type') === 'differential_pressure')>Differential Pressure</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Merek</label>
                <input type="text" name="brand" value="{{ old('brand') }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nomor Seri</label>
                <input type="text" name="serial_number" value="{{ old('serial_number') }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nomor Sertifikat</label>
                <input type="text" name="certificate_no" value="{{ old('certificate_no') }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div></div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Kalibrasi</label>
                <input type="date" name="calibration_date" value="{{ old('calibration_date') }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Jatuh Tempo Kalibrasi</label>
                <input type="date" name="calibration_due" value="{{ old('calibration_due') }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">Simpan</button>
            <a href="{{ route('instruments.index') }}" class="px-5 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm">Batal</a>
        </div>
    </form>
</x-app-layout>
