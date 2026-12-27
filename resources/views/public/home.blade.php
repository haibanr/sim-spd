@extends('layouts.public')

@section('title', 'Beranda | SPD — Satya Dharma Siswa')
@section('meta_description', 'Kenali Satya Dharma Siswa, program kerja, struktur organisasi, dan cara bergabung.')

@section('content')
    <section class="relative isolate flex min-h-[92vh] items-center overflow-hidden bg-slate-900 pt-24 text-white">
        @if ($heroImage)
            <img src="{{ $heroImage }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
        @endif
        <div class="absolute inset-0 -z-10 bg-slate-950/75"></div>

        <div class="mx-auto w-full max-w-7xl px-5 py-24 sm:px-8 lg:py-32">
            <div class="max-w-3xl">
                <div class="meta-label inline-flex items-center gap-2 border border-amber-200/50 bg-slate-950/80 px-3 py-2 text-[10px] font-medium text-amber-100">
                    <span class="size-2 bg-red-300"></span>
                    Kepengurusan 2026 / 2027
                </div>
                <p class="meta-label mt-8 text-xs font-medium text-amber-200">Satya Dharma Siswa</p>
                <h1 class="mt-4 max-w-3xl text-5xl font-semibold leading-[1.08] tracking-tight sm:text-6xl lg:text-7xl">Disiplin dalam sikap.<br><span class="text-amber-200">Berdampak dalam aksi.</span></h1>
                <p class="mt-7 max-w-2xl text-base leading-7 text-slate-200 sm:text-lg sm:leading-8">Kami adalah ruang bagi siswa untuk bertumbuh, berkolaborasi, dan menjaga nilai-nilai baik di lingkungan sekolah.</p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('public.registration.create') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-sm bg-amber-300 px-7 py-3 text-sm font-bold text-slate-950 transition hover:bg-amber-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-200">
                        Gabung dengan SPD
                        <svg aria-hidden="true" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6" /></svg>
                    </a>
                    <a href="{{ route('public.proker.index') }}" class="meta-label inline-flex min-h-12 items-center justify-center rounded-sm border border-white/50 px-7 py-3 text-xs font-medium text-white transition hover:border-amber-200 hover:text-amber-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Lihat Program Kerja</a>
                </div>
            </div>
            <div class="meta-label mt-20 hidden items-center gap-4 text-[10px] font-medium text-slate-300 md:flex">
                <span class="h-px w-12 bg-amber-300"></span>
                Bersama menjaga ruang tumbuh
            </div>
        </div>
        <a href="#program-unggulan" class="meta-label absolute bottom-7 left-1/2 hidden -translate-x-1/2 text-[10px] font-medium text-white/80 transition hover:text-white sm:block">Jelajahi <span class="ml-2">↓</span></a>
    </section>

    <section id="program-unggulan" class="mx-auto max-w-7xl px-5 py-24 sm:px-8">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div class="max-w-2xl">
                <p class="meta-label text-[10px] font-semibold text-amber-800">Bergerak bersama</p>
                <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Program kerja terdekat</h2>
                <p class="mt-4 text-base leading-7 text-slate-600">Ruang untuk belajar, berbagi, dan menghadirkan perubahan positif di sekitar kita.</p>
            </div>
            <a href="{{ route('public.proker.index') }}" class="meta-label inline-flex items-center gap-2 text-[10px] font-semibold text-blue-800 transition hover:text-blue-950">Semua program <span aria-hidden="true">→</span></a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($programs as $program)
                <x-public.program-card :program="$program" />
            @empty
                <p class="border border-slate-300 bg-white p-8 text-slate-600 md:col-span-2 xl:col-span-3">Program terdekat akan segera diumumkan.</p>
            @endforelse
        </div>
    </section>

    <section class="bg-white py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <p class="meta-label text-[10px] font-semibold text-red-800">Cerita dan kabar</p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Kabar terbaru SPD</h2>
                    <p class="mt-4 text-base leading-7 text-slate-600">Potongan cerita dari kegiatan, kolaborasi, dan perjalanan anggota.</p>
                </div>
                <a href="{{ route('public.proker.index') }}" class="meta-label inline-flex items-center gap-2 text-[10px] font-semibold text-blue-800 transition hover:text-blue-950">Lihat agenda <span aria-hidden="true">→</span></a>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @forelse ($news as $item)
                    <article class="overflow-hidden border border-slate-300 bg-white">
                        <img src="{{ $item['image_url'] }}" alt="Dokumentasi {{ $item['title'] }}" class="aspect-[4/3] w-full object-cover">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold leading-snug text-slate-950">{{ $item['title'] }}</h3>
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $item['excerpt'] }}</p>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-slate-600">Belum ada berita dengan dokumentasi foto.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($publicAnnouncements->isNotEmpty())
        <section class="border-y border-slate-200 bg-amber-50 py-16">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <p class="meta-label text-[10px] font-semibold text-amber-800">Informasi resmi</p>
                <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Pengumuman SPD</h2>
                <div class="mt-7 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($publicAnnouncements as $announcement)
                        <article class="border border-amber-200 bg-white p-5">
                            <p class="meta-label text-[9px] text-slate-600">{{ $announcement->published_at?->format('d M Y') ?? 'SPD' }}</p>
                            <h3 class="mt-3 text-lg font-semibold text-slate-950">{{ $announcement->title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-700">{{ \Illuminate\Support\Str::limit($announcement->body, 180) }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="bg-amber-300">
        <div class="mx-auto flex max-w-7xl flex-col gap-7 px-5 py-16 sm:px-8 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="meta-label text-[10px] font-semibold text-amber-950">Langkahmu dimulai di sini</p>
                <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">Siap bertumbuh bersama?</h2>
            </div>
            <a href="{{ route('public.registration.create') }}" class="inline-flex items-center justify-center rounded-sm bg-slate-950 px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-slate-800">Pelajari pendaftaran <span class="ml-2" aria-hidden="true">→</span></a>
        </div>
    </section>
@endsection
