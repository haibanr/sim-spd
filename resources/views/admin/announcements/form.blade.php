@extends('layouts.dashboard')

@php($isEditing = $announcement->exists)

@section('title', ($isEditing ? 'Edit' : 'Buat').' Pengumuman | Dashboard Admin SPD')

@section('content')
    <div class="border-b border-slate-300 pb-7">
        <a href="{{ route('admin.announcements.index') }}" class="meta-label text-[9px] font-semibold text-blue-800 hover:text-blue-950">← Pengumuman</a>
        <p class="meta-label mt-6 text-[10px] font-semibold text-amber-800">Informasi anggota</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">{{ $isEditing ? 'Edit pengumuman' : 'Buat pengumuman' }}</h1>
    </div>

    <form
        method="POST"
        action="{{ $isEditing ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
        class="mt-7 max-w-3xl space-y-5 border border-slate-300 bg-white p-5 sm:p-7"
    >
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div>
            <label for="title" class="meta-label mb-2 block text-[9px] font-semibold text-slate-700">Judul</label>
            <input id="title" name="title" type="text" value="{{ old('title', $announcement->title) }}" required maxlength="180" class="min-h-11 w-full rounded-sm border-slate-300 text-sm focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">
            @error('title') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="body" class="meta-label mb-2 block text-[9px] font-semibold text-slate-700">Isi pengumuman</label>
            <textarea id="body" name="body" rows="9" required maxlength="50000" class="w-full rounded-sm border-slate-300 text-sm leading-6 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">{{ old('body', $announcement->body) }}</textarea>
            @error('body') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="audience" class="meta-label mb-2 block text-[9px] font-semibold text-slate-700">Target audiens</label>
                <select id="audience" name="audience" required class="min-h-11 w-full rounded-sm border-slate-300 text-sm focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">
                    <option value="all" @selected(old('audience', $announcement->audience ?: 'all') === 'all')>Semua / publik</option>
                    <option value="applicants" @selected(old('audience', $announcement->audience) === 'applicants')>Calon anggota</option>
                    <option value="accepted_only" @selected(old('audience', $announcement->audience) === 'accepted_only')>Anggota diterima</option>
                </select>
                @error('audience') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="published_at" class="meta-label mb-2 block text-[9px] font-semibold text-slate-700">Tanggal terbit</label>
                <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}" class="min-h-11 w-full rounded-sm border-slate-300 text-sm focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">
                @error('published_at') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <label for="is_published" class="flex items-center gap-3 border-t border-slate-200 pt-5 text-sm text-slate-800">
            <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $announcement->is_published)) class="size-4 rounded-sm border-slate-400 text-amber-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-700">
            Publikasikan pengumuman
        </label>

        <button type="submit" class="meta-label bg-amber-300 px-5 py-3 text-[10px] font-semibold text-slate-950 hover:bg-amber-200">{{ $isEditing ? 'Simpan perubahan' : 'Simpan pengumuman' }}</button>
    </form>
@endsection
