<x-app-layout>
    <x-slot name="header">Tambah Kamar</x-slot>

    <form method="POST" action="{{ route('rooms.store') }}" class="bg-white p-6 rounded-xl border border-slate-200 max-w-2xl space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Bangsal</label>
                <select name="ward_id" required class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">-- Pilih Bangsal --</option>
                    @foreach($wards as $w)
                        <option value="{{ $w->id }}" @selected(old('ward_id') == $w->id)>{{ $w->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kode Kamar</label>
                <input type="text" value="Otomatis (berdasarkan kode bangsal)" disabled class="w-full rounded-lg border-slate-200 bg-slate-50 text-slate-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nama Kamar</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Gedung</label>
                <input type="text" name="building" value="{{ old('building') }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Lantai</label>
                <input type="text" name="floor" value="{{ old('floor') }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Panjang (m)</label>
                <input type="number" step="0.01" name="length" value="{{ old('length') }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Lebar (m)</label>
                <input type="number" step="0.01" name="width" value="{{ old('width') }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tinggi (m)</label>
                <input type="number" step="0.01" name="height" value="{{ old('height') }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">Simpan</button>
            <a href="{{ route('rooms.index') }}" class="px-5 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm">Batal</a>
        </div>
    </form>
</x-app-layout>
