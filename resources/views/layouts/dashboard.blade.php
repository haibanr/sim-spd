<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f172a">
    <title>@yield('title', 'Dashboard SPD')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Work+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <header class="border-b border-slate-800 bg-slate-950 text-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-5 sm:px-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center justify-between gap-5">
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('applicant.dashboard') }}" class="flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded-sm bg-amber-300 font-mono text-sm font-semibold text-slate-950">SPD</span>
                    <span>
                        <span class="block text-lg font-semibold">Satya Dharma Siswa</span>
                        <span class="meta-label block text-[9px] text-slate-400">Portal anggota</span>
                    </span>
                </a>
                <span class="meta-label text-[10px] text-amber-200">{{ auth()->user()->role }}</span>
            </div>

            <div class="flex flex-wrap items-center gap-x-5 gap-y-3">
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="meta-label text-[10px] font-medium text-slate-200 hover:text-amber-200">Ringkasan</a>
                    <a href="{{ route('admin.applicants.index') }}" class="meta-label text-[10px] font-medium text-slate-200 hover:text-amber-200">Pendaftar</a>
                    <a href="{{ route('admin.announcements.index') }}" class="meta-label text-[10px] font-medium text-slate-200 hover:text-amber-200">Pengumuman</a>
                @else
                    <a href="{{ route('applicant.dashboard') }}" class="meta-label text-[10px] font-medium text-slate-200 hover:text-amber-200">Dashboard</a>
                @endif
                <a href="{{ route('public.home') }}" class="meta-label text-[10px] font-medium text-slate-300 hover:text-white">Portal publik</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="meta-label border border-white/30 px-3 py-2 text-[10px] font-medium text-white hover:border-amber-200 hover:text-amber-100">Logout</button>
                </form>
            </div>
        </div>
    </header>

    @if (session('success'))
        <div class="mx-auto max-w-7xl px-5 pt-6 sm:px-8">
            <p role="status" class="border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-900">{{ session('success') }}</p>
        </div>
    @endif

    <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8 lg:py-14">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-slate-600 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <span>&copy; {{ now()->year }} SPD — Satya Dharma Siswa</span>
            <span class="meta-label text-[9px]">Disiplin · Kepedulian · Kepemimpinan</span>
        </div>
    </footer>
</body>
</html>
