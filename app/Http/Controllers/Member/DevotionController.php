<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Devotion;
use Illuminate\View\View;

/**
 * Shows one full-screen devotion. Publication status is checked on the server
 * so a member cannot access an unpublished devotion by guessing its URL.
 */
class DevotionController extends Controller
{
    public function show(Devotion $devotion): View
    {
        abort_unless($devotion->is_published, 404);

        return view('member.devotions.show', compact('devotion'));
    }
}
