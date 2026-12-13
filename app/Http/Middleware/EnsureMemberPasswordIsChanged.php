<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureMemberPasswordIsChanged
{
    public function handle(Request $request, Closure $next)
    {
        $member = $request->user('member');
        $routeName = $request->route()?->getName();

        if (
            $member?->must_change_password
            && ! in_array($routeName, [
                'member.password.change',
                'member.password.change.update',
                'member.logout',
            ], true)
        ) {
            return redirect()->route('member.password.change');
        }

        return $next($request);
    }
}
