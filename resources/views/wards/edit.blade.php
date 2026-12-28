<x-app-layout>
    <x-slot name="header">Edit Bangsal: {{ $ward->name }}</x-slot>

    <form method="POST" action="{{ route('wards.update', $ward) }}" class="bg-white p-6 rounded-xl border border-slate-200 max-w-xl space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Kode Bangsal</label>
            <input type="text" name="code" value="{{ old('code', $ward->code) }}" required maxlength="20" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nama Bangsal</label>
            <input type="text" name="name" value="{{ old('name', $ward->name) }}" required class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border-slate-300 text-sm">{{ old('description', $ward->description) }}</textarea>
        </div>
        <div>
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $ward->is_active))>
                <span>Aktif</span>
            </label>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">Perbarui</button>
            <a href="{{ route('wards.index') }}" class="px-5 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm">Batal</a>
        </div>
    </form>
</x-app-layout>
