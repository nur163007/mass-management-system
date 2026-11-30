<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthCheck
{
    /**
     * Handle an incoming request.
     * Only checks if the user is logged in (has session).
     * Role-based access control is handled at the controller level.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('member_id')) {
            // Remember Me: restore session from a valid remember cookie before guesting.
            if ($this->restoreFromRememberCookie($request)) {
                return $next($request);
            }

            // Remember intended URL + last page so login can return here.
            session(['last_page' => $request->fullUrl()]);
            return redirect()->guest('/');
        }

        // Track last visited page for "return to last page" on re-login.
        session(['last_page' => $request->fullUrl()]);

        if (session('user_status') != 1) {
            session()->flush();
            session(['url.intended' => $request->fullUrl(), 'last_page' => $request->fullUrl()]);
            return redirect('/')->with('error', 'Your account is not active. Please contact the manager.');
        }

        return $next($request);
    }

    /**
     * Restore a session from a persistent "remember_member" cookie.
     */
    protected function restoreFromRememberCookie(Request $request): bool
    {
        $cookie = $request->cookie('remember_member');
        if (!$cookie || !is_string($cookie) || !str_contains($cookie, '|')) {
            return false;
        }

        [$id, $token] = explode('|', $cookie, 2);

        $member = \App\Models\Member::find($id);
        if (!$member || empty($member->remember_token) || !hash_equals($member->remember_token, (string) $token)) {
            return false;
        }

        if ($member->status != 1) {
            return false;
        }

        session([
            'member_name' => $member->full_name,
            'member_id' => $member->id,
            'email' => $member->email,
            'role' => $member->role_id,
            'role_name' => $member->role_name,
            'user_status' => $member->status,
            'profile' => $member->photo,
            'phone' => $member->phone_no,
            'address' => $member->address,
        ]);

        return true;
    }
}
