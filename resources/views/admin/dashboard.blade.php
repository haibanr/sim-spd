@extends('layouts.dashboard')

@section('title', 'Dashboard Admin | SPD')

@section('content')
    <div class="flex flex-col justify-between gap-5 border-b border-slate-300 pb-7 sm:flex-row sm:items-end">
        <div>
            <p class="meta-label text-[10px] font-semibold text-amber-800">Administrasi SPD</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Dashboard Admin</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">Ringkasan rekrutmen dan pengelolaan informasi anggota.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.applicants.index') }}" class="meta-label border border-slate-900 bg-slate-950 px-4 py-3 text-[10px] font-semibold text-white hover:bg-slate-800">Kelola pendaftar</a>
            <a href="{{ route('admin.announcements.index') }}" class="meta-label border border-amber-700 px-4 py-3 text-[10px] font-semibold text-amber-950 hover:bg-amber-50">Pengumuman</a>
        </div>
    </div>

    <section class="mt-8 grid border border-slate-300 bg-white sm:grid-cols-2 lg:grid-cols-5" aria-label="Metrik rekrutmen">
        @foreach ([
            ['label' => 'Total pendaftar', 'value' => $metrics['total'], 'tone' => 'text-slate-950'],
            ['label' => 'Menunggu review', 'value' => $metrics['waiting'], 'tone' => 'text-amber-800'],
            ['label' => 'Diterima', 'value' => $metrics['accepted'], 'tone' => 'text-blue-800'],
            ['label' => 'Ditolak', 'value' => $metrics['rejected'], 'tone' => 'text-red-800'],
            ['label' => 'Pengumuman aktif', 'value' => $metrics['announcements'], 'tone' => 'text-slate-950'],
        ] as $metric)
            <div class="border-b border-slate-200 p-5 last:border-b-0 sm:border-r lg:border-b-0 lg:last:border-r-0">
                <p class="meta-label text-[9px] font-medium text-slate-600">{{ $metric['label'] }}</p>
                <p class="mt-3 font-mono text-3xl font-medium {{ $metric['tone'] }}">{{ $metric['value'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-10">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="meta-label text-[10px] font-semibold text-slate-600">Pembaruan terakhir</p>
                <h2 class="mt-2 text-2xl font-semibold text-slate-950">Pendaftar terbaru</h2>
            </div>
            <a href="{{ route('admin.applicants.index') }}" class="meta-label text-[10px] font-semibold text-blue-800 hover:text-blue-950">Semua pendaftar →</a>
        </div>

        <div class="mt-5 overflow-x-auto border border-slate-300 bg-white">
            <table class="w-full min-w-[720px] border-collapse text-left text-sm">
                <thead class="border-b border-slate-300 bg-slate-100">
                    <tr>
                        <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Nama</th>
                        <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Email</th>
                        <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestRegistrations as $registration)
                        <tr class="border-b border-slate-200 last:border-0 hover:bg-slate-50">
                            <td class="px-4 py-4 font-semibold text-slate-950">
                                <a href="{{ route('admin.applicants.show', $registration) }}" class="underline decoration-slate-300 underline-offset-4 hover:text-blue-800">{{ $registration->full_name ?? $registration->name }}</a>
                            </td>
                            <td class="px-4 py-4 text-slate-700">{{ $registration->email }}</td>
                            <td class="px-4 py-4"><span class="meta-label text-[9px] text-slate-700">{{ $registration->status }}</span></td>
                            <td class="px-4 py-4 text-right"><a href="{{ route('admin.applicants.show', $registration) }}" class="meta-label text-[9px] font-semibold text-blue-800 hover:text-blue-950">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-12 text-center text-slate-600">Belum ada pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
