<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($header) ? strip_tags($header).' - K3RS Monitor' : 'K3RS Monitor' }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    <style>
        html.dark body { background-color: #0f172a; color: #e2e8f0; }
        html.dark .bg-white { background-color: #1e293b !important; }
        html.dark .bg-slate-50 { background-color: #0f172a !important; }
        html.dark .bg-slate-100 { background-color: #334155 !important; }
        html.dark .border-slate-200, html.dark .border-slate-100 { border-color: #334155 !important; }
        html.dark .text-slate-800, html.dark .text-slate-700 { color: #f1f5f9 !important; }
        html.dark .text-slate-600 { color: #cbd5e1 !important; }
        html.dark .text-slate-500, html.dark .text-slate-400 { color: #94a3b8 !important; }
        html.dark .text-teal-700, html.dark .text-teal-600 { color: #2dd4bf !important; }
        html.dark input, html.dark select, html.dark textarea {
            background-color: #0f172a !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }
        html.dark .divide-slate-100 > :not(:last-child) { border-color: #334155 !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased" x-data="{
    sidebarOpen: false,
    dark: document.documentElement.classList.contains('dark'),
    toggleDark() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        localStorage.theme = this.dark ? 'dark' : 'light';
    }
}">
    <div class="min-h-screen flex">
        <!-- Mobile Backdrop -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/40 z-30 md:hidden" style="display:none;"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'flex fixed inset-y-0 left-0 z-40' : 'hidden'" class="w-64 bg-white border-r border-slate-200 md:flex md:flex-col md:static flex-col">
            <div class="p-5 border-b border-slate-200">
                <a href="{{ route('dashboard') }}" class="text-lg font-bold text-teal-700">K3RS Monitor</a>
                <p class="text-xs text-slate-500 mt-0.5">Lingkungan Ruangan RS</p>
            </div>
            <nav class="flex-1 p-4 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Dashboard</a>
                <a href="{{ route('measurements.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('measurements.index','measurements.show') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Data Pengukuran</a>
                {{-- Sementara disembunyikan: Tindak Lanjut --}}
                {{-- <a href="{{ route('corrective-actions.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('corrective-actions.*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Tindak Lanjut</a> --}}

                @if(auth()->user()->hasRole(\App\Enums\UserRole::Petugas, \App\Enums\UserRole::Admin))
                    <a href="{{ route('measurements.create') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('measurements.create') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">+ Input Pengukuran</a>
                @endif

                @if(auth()->user()->hasRole(\App\Enums\UserRole::Verifikator, \App\Enums\UserRole::Admin))
                    @php $pendingCount = \App\Models\Measurement::where('workflow_status', 'submitted')->count(); @endphp
                    <a href="{{ route('measurements.index', ['workflow_status' => 'submitted']) }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <span>Antrean Verifikasi</span>
                        @if($pendingCount > 0)
                            <span class="px-2 py-0.5 text-xs rounded-full bg-amber-100 text-amber-800 font-semibold">{{ $pendingCount }}</span>
                        @endif
                    </a>
                @endif

                @if(auth()->user()->hasRole(\App\Enums\UserRole::Admin, \App\Enums\UserRole::Verifikator, \App\Enums\UserRole::Manajemen))
                    <a href="{{ route('reports.monthly') }}" target="_blank" class="block px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100">Laporan Bulanan PDF</a>
                @endif

                @if(auth()->user()->hasRole(\App\Enums\UserRole::Admin))
                    <div class="pt-4 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Master Data</div>
                    <a href="{{ route('wards.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('wards.*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Bangsal &amp; Standar</a>
                    <a href="{{ route('rooms.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('rooms.*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Kamar</a>
                    <a href="{{ route('instruments.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('instruments.*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Alat Ukur</a>
                    <a href="{{ route('devices.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('devices.*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Perangkat</a>
                    {{-- Sementara disembunyikan: Jadwal --}}
                    {{-- <a href="{{ route('schedules.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('schedules.*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Jadwal</a> --}}
                    <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('users.*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Manajemen User</a>
                @endif
            </nav>
            <div class="p-4 border-t border-slate-200 text-xs text-slate-600">
                <div class="font-semibold">{{ auth()->user()->name }}</div>
                <div class="text-slate-400 uppercase">{{ auth()->user()->role->value }}</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="text-rose-600 hover:underline">Keluar</button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100" aria-label="Menu">☰</button>
                    <h1 class="text-lg font-semibold text-slate-800">{{ $header ?? 'Dashboard' }}</h1>
                </div>
                <div class="flex items-center gap-4">
                    <button type="button" @click="toggleDark()" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-medium hover:bg-slate-100" x-text="dark ? '☀️ Light' : '🌙 Dark'"></button>
                    <div class="text-xs text-slate-500">{{ now()->translatedFormat('d F Y') }}</div>
                </div>
            </header>

            <main class="p-6 flex-1">
                @if(session('status'))
                    <div class="mb-4 p-3 rounded-lg bg-teal-50 border border-teal-200 text-teal-800 text-sm">
                        {{ session('status') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
