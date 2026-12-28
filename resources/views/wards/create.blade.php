<x-app-layout>
    <x-slot name="header">Tambah Bangsal</x-slot>

    <form method="POST" action="{{ route('wards.store') }}" class="bg-white p-6 rounded-xl border border-slate-200 max-w-xl space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Kode Bangsal</label>
            <input type="text" name="code" value="{{ old('code') }}" required maxlength="20" placeholder="Mis. RI, OK, ICU" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nama Bangsal</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border-slate-300 text-sm">{{ old('description') }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">Simpan</button>
            <a href="{{ route('wards.index') }}" class="px-5 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm">Batal</a>
        </div>
    </form>
</x-app-layout>
