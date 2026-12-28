<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - K3RS Monitor</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    <style>
        html.dark body { background-color: #0f172a; color: #e2e8f0; }
        html.dark .bg-white { background-color: #1e293b !important; }
        html.dark .border-slate-200 { border-color: #334155 !important; }
        html.dark .text-slate-700 { color: #f1f5f9 !important; }
        html.dark .text-slate-500 { color: #94a3b8 !important; }
        html.dark input { background-color: #0f172a !important; border-color: #475569 !important; color: #f1f5f9 !important; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
        <div class="text-center mb-6">
            <img src="/images/logorsud.png" alt="Logo RSUD" class="h-16 mx-auto mb-3 object-contain">
            <h1 class="text-xl font-bold text-teal-700">K3RS Monitor</h1>
            <p class="text-sm text-slate-500 mt-1">Pemantauan Lingkungan Ruangan Rumah Sakit</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-rose-50 text-rose-700 text-sm">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 bg-teal-600 text-white rounded-lg font-medium hover:bg-teal-700">Masuk</button>
        </form>
    </div>
</body>
</html>
