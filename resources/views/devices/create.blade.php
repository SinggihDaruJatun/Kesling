<x-app-layout>
    <x-slot name="header">Tambah Perangkat</x-slot>

    <form method="POST" action="{{ route('devices.store') }}" class="bg-white p-6 rounded-xl border border-slate-200 max-w-2xl space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nama Perangkat</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Mis. AC Split Ruang 1" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Jenis Perangkat</label>
                <select name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="AC" @selected(old('type') === 'AC')>AC</option>
                    <option value="Exhaust" @selected(old('type') === 'Exhaust')>Exhaust</option>
                    <option value="Kipas Angin" @selected(old('type') === 'Kipas Angin')>Kipas Angin</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Panjang (m)</label>
                <input type="number" step="0.001" name="length_m" value="{{ old('length_m') }}" placeholder="Untuk persegi" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Lebar (m)</label>
                <input type="number" step="0.001" name="width_m" value="{{ old('width_m') }}" placeholder="Untuk persegi" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Jari-jari (m)</label>
                <input type="number" step="0.001" name="radius_m" value="{{ old('radius_m') }}" placeholder="Untuk lingkaran" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
        <p class="text-xs text-slate-500">Isi Panjang &amp; Lebar untuk perangkat persegi, atau Jari-jari untuk perangkat lingkaran. Luas (m2) dihitung otomatis.</p>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">Simpan</button>
            <a href="{{ route('devices.index') }}" class="px-5 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm">Batal</a>
        </div>
    </form>
</x-app-layout>
