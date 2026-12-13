<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Support\MemberProfileLoader;
use Illuminate\Http\Request;

class MemberProfileController extends Controller
{
    public function show(Request $request, Member $member)
    {
        abort_unless($request->user()?->canViewMember($member), 403);

        return view('admin.members.preview', [
            'member' => MemberProfileLoader::load($member),
        ]);
    }
}
