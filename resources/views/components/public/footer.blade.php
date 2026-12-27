<footer class="bg-slate-950 text-slate-300">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 py-16 sm:px-8 md:grid-cols-2 lg:grid-cols-4">
        <div class="lg:col-span-2">
            <a href="{{ route('public.home') }}" class="inline-flex items-center gap-3 text-white">
                <img src="{{ asset('storage/images/logo_spd.webp') }}" alt="" class="size-11 shrink-0 bg-white object-contain">
                <span class="text-xl font-extrabold tracking-wide">Satya Dharma Siswa</span>
            </a>
            <p class="mt-5 max-w-md text-sm leading-7 text-slate-400">Organisasi siswa yang bertumbuh dalam disiplin, kepedulian, dan kepemimpinan. Bergerak bersama untuk sekolah yang lebih baik.</p>
        </div>
        <div>
            <h2 class="meta-label text-xs font-semibold text-amber-200">Jelajahi</h2>
            <ul class="mt-5 space-y-3 text-sm">
                <li><a class="transition hover:text-white" href="{{ route('public.home') }}">Beranda</a></li>
                <li><a class="transition hover:text-white" href="{{ route('public.struktur') }}">Profil & Struktur</a></li>
                <li><a class="transition hover:text-white" href="{{ route('public.proker.index') }}">Proker & Berita</a></li>
                <li><a class="transition hover:text-white" href="{{ route('public.registration.create') }}">Pendaftaran</a></li>
            </ul>
        </div>
        <div>
            <h2 class="meta-label text-xs font-semibold text-amber-200">Kontak</h2>
            <a class="mt-5 inline-block text-sm text-white transition hover:text-amber-300" href="mailto:spd@stis.ac.id">spd@stis.ac.id</a>
            <a class="meta-label mt-4 inline-block text-[10px] font-semibold text-white transition hover:text-amber-300" href="https://www.instagram.com/spdstis/" target="_blank" rel="noopener noreferrer" aria-label="Instagram SPD @spdstis">@spdstis · Instagram</a>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-slate-500 sm:px-8 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} SPD — Satya Dharma Siswa. Seluruh hak cipta dilindungi.</p>
            <p>Dibangun dengan semangat kebersamaan.</p>
        </div>
    </div>
</footer>
