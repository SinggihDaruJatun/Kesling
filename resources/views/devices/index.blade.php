<x-app-layout>
    <x-slot name="header">Master Perangkat (AC, Exhaust, Kipas Angin)</x-slot>

    <div class="mb-4 flex justify-end">
        <a href="{{ route('devices.create') }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">+ Tambah Perangkat</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="p-3">Nama Perangkat</th>
                    <th class="p-3">Jenis</th>
                    <th class="p-3">Panjang x Lebar (m)</th>
                    <th class="p-3">Jari-jari (m)</th>
                    <th class="p-3">Luas (m2)</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($devices as $d)
                    <tr>
                        <td class="p-3 font-medium">{{ $d->name }}</td>
                        <td class="p-3">{{ $d->type }}</td>
                        <td class="p-3">{{ $d->length_m ? "{$d->length_m} x {$d->width_m}" : '-' }}</td>
                        <td class="p-3">{{ $d->radius_m ?? '-' }}</td>
                        <td class="p-3 font-semibold">{{ $d->area_m2 }} m2</td>
                        <td class="p-3">{{ $d->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="p-3 flex items-center gap-3">
                            <a href="{{ route('devices.edit', $d) }}" class="text-amber-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('devices.destroy', $d) }}" onsubmit="return confirm('Hapus perangkat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-4 text-center text-slate-500">Belum ada data perangkat.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $devices->links() }}</div>
    </div>
</x-app-layout>
