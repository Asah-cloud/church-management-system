<?php

namespace App\Livewire;

use App\Models\Announcement;
use Livewire\Component;

class AnnouncementsList extends Component
{
    /**
     * This component only fetches data now — slide switching happens
     * entirely client-side via Alpine in the Blade view, so no need
     * for $current/next()/goTo() methods or server round-trips.
     */
    public function render()
    {
        return view('livewire.announcements-list', [
            // 'latest()' orders newest-first, matching "latest announcements take priority"
            'announcements' => Announcement::where('is_published', true)
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->latest()
                ->get(),
        ]);
    }
}