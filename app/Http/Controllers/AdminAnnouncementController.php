<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnnouncementRequest;
use App\Http\Requests\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class AdminAnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::query()
            ->with('creator:id,name')
            ->latest()
            ->paginate(20);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('admin.announcements.form', ['announcement' => new Announcement]);
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $isPublished = $request->boolean('is_published');

        Announcement::query()->create([
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'body' => $validated['body'],
            'audience' => $validated['audience'],
            'is_published' => $isPublished,
            'published_at' => $validated['published_at'] ?? ($isPublished ? now() : null),
            'created_by' => $request->user()->id,
        ]);

        return to_route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(
        UpdateAnnouncementRequest $request,
        Announcement $announcement,
    ): RedirectResponse {
        $validated = $request->validated();
        $isPublished = $request->boolean('is_published');

        $announcement->update([
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title'], $announcement->id),
            'body' => $validated['body'],
            'audience' => $validated['audience'],
            'is_published' => $isPublished,
            'published_at' => $validated['published_at'] ?? ($isPublished ? ($announcement->published_at ?? now()) : null),
        ]);

        return to_route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function togglePublished(Announcement $announcement): RedirectResponse
    {
        $announcement->is_published = ! $announcement->is_published;

        if ($announcement->is_published && $announcement->published_at === null) {
            $announcement->published_at = now();
        }

        $announcement->save();

        return to_route('admin.announcements.index')
            ->with('success', $announcement->is_published ? 'Pengumuman dipublikasikan.' : 'Pengumuman disembunyikan.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return to_route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'pengumuman';
        $slug = $baseSlug;
        $suffix = 2;

        while (Announcement::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
