@extends('layouts.dashboard')

@section('title', 'Pengumuman | Dashboard Admin SPD')

@section('content')
    <div class="flex flex-col justify-between gap-5 border-b border-slate-300 pb-7 sm:flex-row sm:items-end">
        <div>
            <p class="meta-label text-[10px] font-semibold text-amber-800">Informasi anggota</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Pengumuman</h1>
            <p class="mt-3 text-sm text-slate-600">Buat informasi untuk publik, calon anggota, atau anggota yang diterima.</p>
        </div>
        <a href="{{ route('admin.announcements.create') }}" class="meta-label bg-amber-300 px-5 py-3 text-[10px] font-semibold text-slate-950 hover:bg-amber-200">Buat pengumuman</a>
    </div>

    <div class="mt-7 overflow-x-auto border border-slate-300 bg-white">
        <table class="w-full min-w-[900px] border-collapse text-left text-sm">
            <thead class="border-b border-slate-300 bg-slate-100">
                <tr>
                    <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Pengumuman</th>
                    <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Audiens</th>
                    <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Terbit</th>
                    <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Dibuat oleh</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($announcements as $announcement)
                    <tr class="border-b border-slate-200 last:border-0">
                        <td class="px-4 py-4">
                            <p class="font-semibold text-slate-950">{{ $announcement->title }}</p>
                            <p class="meta-label mt-1 text-[9px] text-slate-500">{{ $announcement->slug }}</p>
                        </td>
                        <td class="px-4 py-4 text-slate-700">{{ ['all' => 'Publik', 'applicants' => 'Calon anggota', 'accepted_only' => 'Anggota diterima'][$announcement->audience] ?? $announcement->audience }}</td>
                        <td class="px-4 py-4">
                            <span class="meta-label border px-2 py-1 text-[9px] {{ $announcement->is_published ? 'border-green-300 bg-green-50 text-green-900' : 'border-slate-300 bg-slate-100 text-slate-700' }}">
                                {{ $announcement->is_published ? 'Terbit' : 'Draft' }}
                            </span>
                            @if ($announcement->published_at)
                                <p class="meta-label mt-2 text-[9px] text-slate-500">{{ $announcement->published_at->format('d M Y H:i') }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-slate-700">{{ $announcement->creator?->name ?? '—' }}</td>
                        <td class="px-4 py-4">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="meta-label text-[9px] font-semibold text-blue-800 hover:text-blue-950">Edit</a>
                                <form action="{{ route('admin.announcements.publish', $announcement) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="meta-label text-[9px] font-semibold text-amber-900 hover:text-amber-700">{{ $announcement->is_published ? 'Unpublish' : 'Publish' }}</button>
                                </form>
                                <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="meta-label text-[9px] font-semibold text-red-800 hover:text-red-950">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-12 text-center text-slate-600">Belum ada pengumuman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $announcements->links() }}</div>
@endsection
