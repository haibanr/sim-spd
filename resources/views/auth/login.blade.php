@extends('layouts.public')

@section('title', 'Login | SPD')
@section('meta_description', 'Masuk ke akun Satya Dharma Siswa.')

@section('content')
    <section class="min-h-[75vh] bg-slate-50 px-5 pb-20 pt-36 sm:px-8">
        <div class="mx-auto max-w-xl">
            <div class="border border-slate-300 bg-white p-6 sm:p-9">
                <p class="meta-label text-[10px] font-semibold text-amber-800">Ruang anggota SPD</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Masuk ke akun</h1>
                <p class="mt-3 text-sm leading-6 text-slate-600">Gunakan email @stis.ac.id dan password yang kamu daftarkan.</p>

                @if (session('success'))
                    <div role="status" class="mt-6 border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mt-6 border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                        <p class="font-semibold">Login belum berhasil. Periksa email dan password, lalu coba lagi.</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 placeholder:text-slate-400 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800"
                            placeholder="nama@stis.ac.id"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 placeholder:text-slate-400 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800"
                            placeholder="Masukkan password"
                        >
                        @error('password')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <label for="remember" class="flex items-center gap-3 text-sm text-slate-700">
                        <input id="remember" name="remember" type="checkbox" value="1" class="size-4 rounded-sm border-slate-400 text-amber-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-700">
                        Ingat saya
                    </label>

                    <button type="submit" class="meta-label min-h-12 w-full rounded-sm bg-amber-300 px-6 py-3 text-xs font-semibold text-slate-950 transition hover:bg-amber-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-700">
                        Login
                    </button>
                </form>

                <p class="mt-7 border-t border-slate-200 pt-5 text-sm text-slate-600">
                    Belum menjadi anggota?
                    <a href="{{ route('public.registration.create') }}" class="font-semibold text-blue-800 underline decoration-blue-300 underline-offset-4 hover:text-blue-950">Daftar di sini</a>
                </p>
            </div>
        </div>
    </section>
@endsection
