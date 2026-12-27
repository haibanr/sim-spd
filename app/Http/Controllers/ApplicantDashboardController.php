<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicantDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $registration = Registration::query()
            ->with(['divisionFirst:id,name', 'divisionSecond:id,name'])
            ->where('user_id', $request->user()->id)
            ->first();

        $audiences = ['all', 'applicants'];

        if ($registration?->status === 'accepted' || $request->user()->role === 'member') {
            $audiences[] = 'accepted_only';
        }

        $announcements = Announcement::query()
            ->whereIn('audience', $audiences)
            ->where('is_published', true)
            ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->latest('published_at')
            ->get();

        return view('applicant.dashboard', compact('announcements', 'registration'));
    }

    public function downloadCv(Request $request): StreamedResponse
    {
        $registration = Registration::query()
            ->where('user_id', $request->user()->id)
            ->firstOrFail();
        $path = $registration->cv_path ?? $registration->portfolio_path;

        abort_if($path === null || ! Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->download($path);
    }
}
