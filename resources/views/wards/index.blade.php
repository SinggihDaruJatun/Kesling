<x-app-layout>
    <x-slot name="header">Master Bangsal &amp; Standar Baku Mutu</x-slot>

    <div class="mb-4 flex justify-end">
        <a href="{{ route('wards.create') }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">+ Tambah Bangsal</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="p-3">Kode</th>
                    <th class="p-3">Nama Bangsal</th>
                    <th class="p-3">Jumlah Kamar</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($wards as $w)
                    <tr>
                        <td class="p-3 font-mono">{{ $w->code }}</td>
                        <td class="p-3 font-medium">{{ $w->name }}</td>
                        <td class="p-3">{{ $w->rooms_count }}</td>
                        <td class="p-3">{{ $w->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="p-3 flex items-center gap-3">
                            <a href="{{ route('wards.show', $w) }}" class="text-teal-600 hover:underline">Standar</a>
                            <a href="{{ route('wards.edit', $w) }}" class="text-amber-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('wards.destroy', $w) }}" onsubmit="return confirm('Hapus bangsal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-4 text-center text-slate-500">Belum ada data bangsal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
