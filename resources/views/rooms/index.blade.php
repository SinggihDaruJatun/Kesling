<x-app-layout>
    <x-slot name="header">Master Kamar</x-slot>

    <div class="mb-4 flex justify-end">
        <a href="{{ route('rooms.create') }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">+ Tambah Kamar</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="p-3">Kode</th>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Bangsal</th>
                    <th class="p-3">Dimensi (P x L x T)</th>
                    <th class="p-3">Volume (m3)</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rooms as $r)
                    <tr>
                        <td class="p-3 font-mono">{{ $r->room_code }}</td>
                        <td class="p-3 font-medium">{{ $r->name }}</td>
                        <td class="p-3">{{ $r->ward->name }}</td>
                        <td class="p-3">{{ $r->length }} x {{ $r->width }} x {{ $r->height }}</td>
                        <td class="p-3 font-semibold">{{ $r->volume }}</td>
                        <td class="p-3">{{ $r->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="p-3 flex items-center gap-3">
                            <a href="{{ route('rooms.edit', $r) }}" class="text-amber-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('rooms.destroy', $r) }}" onsubmit="return confirm('Hapus kamar ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-4 text-center text-slate-500">Belum ada data kamar.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $rooms->links() }}</div>
    </div>
</x-app-layout>
