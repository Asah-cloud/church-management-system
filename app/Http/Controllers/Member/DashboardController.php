<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Models\Announcement;

class DashboardController extends Controller
{
    /**
     * Show the member's dashboard.
     * Data fetching now happens inside the AnnouncementsList and
     * DevotionsList Livewire components themselves, not here.
     */
    public function index()
    {
        return view('member.dashboard');
    }

    /**
     * Force-download an announcement's attachment file.
     */
    public function downloadAnnouncement(Announcement $announcement)
    {
        if (! $announcement->attachment_path) {
            abort(404);
        }

        return Storage::disk('public')->download($announcement->attachment_path);
    }
}