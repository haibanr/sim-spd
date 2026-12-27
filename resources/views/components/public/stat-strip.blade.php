@props(['stats' => []])

@php
    $stats = filled($stats) ? $stats : [
        ['label' => 'Anggota Aktif', 'value' => '48', 'note' => 'dari berbagai angkatan'],
        ['label' => 'Divisi', 'value' => '04', 'note' => 'bergerak bersama'],
        ['label' => 'Proker Selesai', 'value' => '12', 'note' => 'terlaksana tahun ini'],
    ];
@endphp

<section class="mx-auto max-w-7xl px-5 py-10 sm:px-8" aria-label="Statistik SPD">
    <div class="grid border-y border-slate-300 bg-amber-50 sm:grid-cols-3">
        @foreach ($stats as $stat)
            <div class="border-b border-slate-200 px-7 py-7 last:border-b-0 sm:border-b-0 sm:border-r sm:last:border-r-0">
                <p class="font-mono text-3xl font-medium tracking-wide text-slate-950">{{ $stat['value'] }}</p>
                <p class="meta-label mt-2 text-[11px] font-semibold text-slate-800">{{ $stat['label'] }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $stat['note'] ?? '' }}</p>
            </div>
        @endforeach
    </div>
</section>
