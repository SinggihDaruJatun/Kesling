<x-app-layout>
    <x-slot name="header">Master Alat Ukur</x-slot>

    <div class="mb-4 flex justify-end">
        <a href="{{ route('instruments.create') }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">+ Tambah Alat Ukur</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Tipe</th>
                    <th class="p-3">No. Seri</th>
                    <th class="p-3">Jatuh Tempo Kalibrasi</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($instruments as $i)
                    <tr>
                        <td class="p-3 font-medium">{{ $i->name }}</td>
                        <td class="p-3">{{ $i->type }}</td>
                        <td class="p-3 font-mono">{{ $i->serial_number }}</td>
                        <td class="p-3 {{ $i->calibration_due->isPast() ? 'text-rose-600 font-semibold' : '' }}">{{ $i->calibration_due->format('d/m/Y') }}</td>
                        <td class="p-3">{{ $i->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="p-3 flex items-center gap-3">
                            <a href="{{ route('instruments.edit', $i) }}" class="text-amber-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('instruments.destroy', $i) }}" onsubmit="return confirm('Hapus alat ukur ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-slate-500">Belum ada data alat ukur.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $instruments->links() }}</div>
    </div>
</x-app-layout>
