@extends('layouts.public')

@section('title', 'Proker & Berita | SPD')
@section('meta_description', 'Jelajahi program kerja, berita, dan dokumentasi kegiatan SPD.')

@section('content')
    <section class="bg-slate-950 px-5 pb-16 pt-36 text-white sm:px-8 sm:pb-20">
        <div class="mx-auto max-w-7xl">
            <p class="meta-label text-[10px] font-semibold text-amber-200">Agenda dan cerita</p>
            <h1 class="mt-4 text-4xl font-semibold tracking-tight sm:text-5xl">Proker & Berita</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-slate-300">Ikuti program, kabar, dan kegiatan yang dijalankan bersama oleh keluarga besar SPD.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8">
        <form action="{{ route('public.proker.index') }}" method="GET" class="grid gap-4 border border-slate-300 bg-white p-5 md:grid-cols-[1fr_240px_auto] md:items-end">
            <div>
                <label for="q" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Cari program</label>
                <input id="q" name="q" type="search" value="{{ $query }}" placeholder="Cari nama, kategori, atau kegiatan..." class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 placeholder:text-slate-400 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">
            </div>
            <div>
                <label for="status" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Status</label>
                <select id="status" name="status" class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">
                    <option value="">Semua status</option>
                    <option value="upcoming" @selected($status === 'upcoming')>Akan Datang</option>
                    <option value="ongoing" @selected($status === 'ongoing')>Berjalan</option>
                    <option value="completed" @selected($status === 'completed')>Selesai</option>
                </select>
            </div>
            <button type="submit" class="meta-label min-h-12 rounded-sm bg-slate-950 px-6 text-[10px] font-medium text-white transition hover:bg-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-700">Terapkan filter</button>
        </form>

        <div class="mt-9 flex items-center justify-between gap-3">
            <p class="text-sm text-slate-600"><span class="font-mono font-medium text-slate-950">{{ $programs->total() }}</span> program ditemukan</p>
            @if ($query !== '' || $status !== '')
                <a href="{{ route('public.proker.index') }}" class="meta-label text-[10px] font-semibold text-blue-800 hover:text-blue-950">Hapus filter</a>
            @endif
        </div>

        <div class="mt-5 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($programs as $program)
                <x-public.program-card :program="$program" />
            @empty
                <div class="border border-dashed border-slate-300 bg-white px-6 py-16 text-center md:col-span-2 xl:col-span-3">
                    <p class="text-lg font-semibold text-slate-900">Belum ada program yang cocok.</p>
                    <p class="mt-2 text-sm text-slate-600">Coba kata kunci atau status lain.</p>
                </div>
            @endforelse
        </div>
        <div class="mt-10">{{ $programs->links() }}</div>
    </section>
@endsection
