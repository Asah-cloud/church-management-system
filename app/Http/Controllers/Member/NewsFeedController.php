<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Announcement;

/**
 * Lists announcements that pass the model's visibility rules, including
 * publication state and any configured start/end dates.
 */
class NewsFeedController extends Controller
{
    public function index()
    {
        $announcements = Announcement::visible()->paginate(9);

        return view('member.news-feed.index', compact('announcements'));
    }
}
