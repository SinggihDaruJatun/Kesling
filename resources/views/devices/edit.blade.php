<x-app-layout>
    <x-slot name="header">Edit Perangkat: {{ $device->name }}</x-slot>

    <form method="POST" action="{{ route('devices.update', $device) }}" class="bg-white p-6 rounded-xl border border-slate-200 max-w-2xl space-y-4">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nama Perangkat</label>
                <input type="text" name="name" value="{{ old('name', $device->name) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Jenis Perangkat</label>
                <select name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                    @foreach(['AC', 'Exhaust', 'Kipas Angin'] as $t)
                        <option value="{{ $t }}" @selected(old('type', $device->type) === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Panjang (m)</label>
                <input type="number" step="0.001" name="length_m" value="{{ old('length_m', $device->length_m) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Lebar (m)</label>
                <input type="number" step="0.001" name="width_m" value="{{ old('width_m', $device->width_m) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Jari-jari (m)</label>
                <input type="number" step="0.001" name="radius_m" value="{{ old('radius_m', $device->radius_m) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
        <div>
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $device->is_active))>
                <span>Aktif</span>
            </label>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">Perbarui</button>
            <a href="{{ route('devices.index') }}" class="px-5 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm">Batal</a>
        </div>
    </form>
</x-app-layout>
