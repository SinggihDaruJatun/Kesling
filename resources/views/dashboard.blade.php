<x-app-layout>
    <x-slot name="header">Dashboard Pemantauan Lingkungan</x-slot>

    <!-- Baris 1: KPI -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500">Bangsal Aktif</div>
            <div class="text-2xl font-bold text-slate-800 mt-1">{{ $kpis['total_wards'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500">Kamar Aktif</div>
            <div class="text-2xl font-bold text-slate-800 mt-1">{{ $kpis['total_rooms'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500">Kepatuhan Bulan Ini (MS)</div>
            <div class="text-2xl font-bold text-teal-600 mt-1">{{ $kpis['compliance_pct'] !== null ? $kpis['compliance_pct'].'%' : '-' }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500">Pengukuran TMS</div>
            <div class="text-2xl font-bold text-rose-600 mt-1">{{ $kpis['tms_count'] }}</div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500">Kamar Belum Diukur</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">{{ $kpis['unmeasured_rooms'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500">Tindak Lanjut Terbuka / Terlambat</div>
            <div class="text-2xl font-bold text-slate-800 mt-1">{{ $kpis['open_actions'] }} <span class="text-sm text-rose-600">({{ $kpis['overdue_actions'] }} telat)</span></div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500">Data Belum Lengkap</div>
            <div class="text-2xl font-bold text-amber-500 mt-1">{{ $kpis['incomplete'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500">Alat Kalibrasi &le; 30 Hari</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">{{ $kpis['calibration_due_soon'] }}</div>
        </div>
    </div>

    <!-- Baris 2: Peringatan Terbaru -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 mb-6">
        <h2 class="font-semibold text-slate-800 mb-3">Peringatan TMS Terbaru</h2>
        @forelse($alerts as $a)
            <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0 text-sm">
                <div>
                    <span class="font-medium">{{ $a->room->ward->name }} - {{ $a->room->name }}</span>
                    <span class="text-rose-600 ml-2">Penyimpangan: {{ implode(', ', array_keys($a->violations ?? [])) }}</span>
                </div>
                <a href="{{ route('measurements.show', $a) }}" class="text-teal-600 hover:underline">Detail</a>
            </div>
        @empty
            <p class="text-sm text-slate-500">Tidak ada peringatan TMS.</p>
        @endforelse
    </div>

    <!-- Baris 3: Tabel Monitoring Terkini -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <div class="p-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-800">Monitoring Terkini</h2>
            <a href="{{ route('measurements.index') }}" class="text-sm text-teal-600 hover:underline">Lihat Semua</a>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Ruangan</th>
                    <th class="p-3">Lux</th>
                    <th class="p-3">Suhu</th>
                    <th class="p-3">RH</th>
                    <th class="p-3">Bising</th>
                    <th class="p-3">ACH</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Alur</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recent as $m)
                    <tr>
                        <td class="p-3">{{ $m->measured_at->format('d/m/Y H:i') }}</td>
                        <td class="p-3"><a href="{{ route('measurements.show', $m) }}" class="text-teal-700 font-medium hover:underline">{{ $m->room->ward->code }} - {{ $m->room->name }}</a></td>
                        <td class="p-3 {{ $m->lux_status->value === 'FAIL' ? 'text-rose-600 font-semibold' : '' }}">{{ $m->lux_value ?? '-' }}</td>
                        <td class="p-3 {{ $m->temp_status->value === 'FAIL' ? 'text-rose-600 font-semibold' : '' }}">{{ $m->temp_value ?? '-' }}</td>
                        <td class="p-3 {{ $m->humidity_status->value === 'FAIL' ? 'text-rose-600 font-semibold' : '' }}">{{ $m->humidity_value ?? '-' }}</td>
                        <td class="p-3 {{ $m->noise_status->value === 'FAIL' ? 'text-rose-600 font-semibold' : '' }}">{{ $m->noise_value ?? '-' }}</td>
                        <td class="p-3 {{ $m->ach_status->value === 'FAIL' ? 'text-rose-600 font-semibold' : '' }}">{{ $m->ach_value ?? '-' }}</td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                {{ $m->compliance_status->value === 'MS' ? 'bg-emerald-100 text-emerald-700' : ($m->compliance_status->value === 'TMS' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $m->compliance_status->value }}
                            </span>
                        </td>
                        <td class="p-3 text-xs uppercase text-slate-500">{{ $m->workflow_status->value }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="p-4 text-center text-slate-500">Belum ada data pengukuran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
