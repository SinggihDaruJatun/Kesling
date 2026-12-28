<x-app-layout>
    <x-slot name="header">Jadwal Pengukuran</x-slot>
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr><th class="p-3">Kamar</th><th class="p-3">Frekuensi</th><th class="p-3">Jatuh Tempo Berikutnya</th><th class="p-3">Petugas</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($schedules as $s)
                    <tr>
                        <td class="p-3 font-medium">{{ $s->room->ward->code }} - {{ $s->room->name }}</td>
                        <td class="p-3">Setiap {{ $s->frequency_months }} bulan</td>
                        <td class="p-3">{{ $s->next_due_date->format('d/m/Y') }}</td>
                        <td class="p-3">{{ $s->assignedUser?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-slate-500">Belum ada jadwal.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $schedules->links() }}</div>
    </div>
</x-app-layout>
