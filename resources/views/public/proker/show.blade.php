@extends('layouts.public')

@section('title', $program['title'].' | SPD')
@section('meta_description', $program['short_description'])

@section('content')
    <section class="bg-slate-50 px-5 pb-20 pt-36 sm:px-8">
        <div class="mx-auto max-w-4xl">
            <a href="{{ route('public.proker.index') }}" class="meta-label inline-flex items-center gap-2 text-[10px] font-medium text-blue-800 transition hover:text-blue-950"><span aria-hidden="true">←</span> Kembali ke Proker & Berita</a>
            <article class="mt-7 overflow-hidden border border-slate-300 bg-white">
                <img src="{{ $program['image_url'] }}" alt="Dokumentasi {{ $program['title'] }}" class="aspect-[16/9] w-full object-cover">
                <div class="p-6 sm:p-9">
                    <h1 class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">{{ $program['title'] }}</h1>
                    <p class="mt-4 text-base leading-7 text-slate-600">{{ $program['short_description'] }}</p>
                </div>
            </article>
            <a href="{{ route('public.registration.create') }}" class="meta-label mt-7 inline-flex border border-amber-700 bg-amber-300 px-5 py-3 text-[10px] font-semibold text-slate-950 transition hover:bg-amber-200">Tertarik bergabung?</a>
        </div>
    </section>
@endsection
