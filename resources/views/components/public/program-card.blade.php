@props(['program'])

<article class="group overflow-hidden border border-slate-300 bg-white transition-colors hover:border-amber-700">
    <a href="{{ route('public.proker.show', $program['slug']) }}" class="block focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-700">
        <img src="{{ $program['image_url'] }}" alt="Dokumentasi {{ $program['title'] }}" class="aspect-[4/3] w-full object-cover">
        <div class="p-6">
            <h3 class="text-xl font-semibold leading-snug text-slate-950">{{ $program['title'] }}</h3>
            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $program['short_description'] }}</p>
        </div>
    </a>
</article>
