@extends('layouts.public')

@section('title', 'Profil & Struktur | SPD')
@section('meta_description', 'Kenali divisi Satya Dharma Siswa dan peran singkatnya.')

@section('content')
    <section class="bg-slate-950 px-5 pb-16 pt-36 text-white sm:px-8 sm:pb-20">
        <div class="mx-auto max-w-7xl">
            <p class="meta-label text-[10px] font-semibold text-amber-200">Organisasi SPD</p>
            <h1 class="mt-4 text-4xl font-semibold tracking-tight sm:text-5xl">Satu tujuan,<br class="sm:hidden"> banyak peran.</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-slate-300">Kenali divisi-divisi SPD dan peran yang dijalankan untuk menjaga disiplin, kepedulian, dan kebersamaan.</p>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="mb-16 max-w-3xl border-l-2 border-amber-500 pl-6">
                <p class="meta-label text-[10px] font-semibold text-amber-800">Tentang SPD</p>
                <p class="mt-3 text-base leading-7 text-slate-700">SPD (Satuan Penegak Disiplin) merupakan salah satu Unit Kegiatan Khusus (UKK) yang ada di kampus kedinasan Politeknik Statistika STIS. Unit ini dibentuk dengan tujuan menjaga kedisiplinan di lingkungan kampus dan sebagai pionir penegak peraturan institusi.</p>
            </div>
            <div class="max-w-2xl">
                <p class="meta-label text-[10px] font-semibold text-red-800">Bekerja dalam tim</p>
                <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Divisi SPD</h2>
                <p class="mt-4 text-base leading-7 text-slate-600">Setiap divisi membawa keahlian yang berbeda dengan satu semangat yang sama.</p>
            </div>
            <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($divisions as $division)
                    <article class="overflow-hidden border border-slate-300 bg-white">
                        <img src="{{ $division['image_url'] }}" alt="Anggota divisi {{ $division['name'] }}" class="aspect-[4/3] w-full object-cover">
                        <div class="p-5">
                            <h3 class="text-xl font-semibold text-slate-950">{{ $division['name'] }}</h3>
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $division['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
