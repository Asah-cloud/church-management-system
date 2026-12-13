<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Notifications\WelcomeMemberNotification;
use App\Rules\InternationalPhoneNumber;
use App\Support\FamilyLinkMatcher;
use App\Support\MemberPhoneGuard;
use App\Support\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

/**
 * Handles the member-facing authentication lifecycle.
 *
 * Staff use Filament and Laravel's default web guard. Parish members use this
 * controller and the separate member guard. Registration does not log someone
 * in automatically: it returns them to Login for a fresh credential check.
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('member.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required'],
        ]);

        // A member may sign in with either their email address or phone number.
        // The helper canonicalises a phone number before it is searched.
        $member = $this->memberForLogin($credentials['login']);

        if ($member && Hash::check($credentials['password'], $member->password)) {
            Auth::guard('member')->login($member, $request->boolean('remember'));
            $request->session()->regenerate();

            // Imported members receive a temporary SMS password. This flag
            // keeps them out of the portal until they set a private password.
            if ($member->must_change_password) {
                return redirect()->route('member.password.change');
            }

            return redirect()->route('member.dashboard');
        }

        return back()->withErrors([
            'login' => 'These credentials do not match our records.',
        ])->onlyInput('login');
    }

    public function showRegister()
    {
        return view('member.auth.register');
    }

    /**
     * Handle self-registration with the full bio field set.
     * Parish ID is generated automatically by the Member model,
     * so we don't set it here.
     *
     * After registering, the member is sent to the LOGIN page
     * (not auto-logged in) so they log in fresh with their new credentials.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'other_name' => ['nullable', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female'],
            'date_of_birth' => ['nullable', 'date'],
            'nationality' => ['nullable', 'string', 'max:255'],
            'marital_status' => ['nullable', 'in:single,married,divorced,widowed'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'profession' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('members', 'email')],
            'phone' => ['required', 'string', new InternationalPhoneNumber],
            'alternative_phone' => ['nullable', 'string', new InternationalPhoneNumber],
            'address' => ['nullable', 'string'],
            'gps_address' => ['nullable', 'string', 'max:255'],
            'scc' => ['required', Rule::in(array_keys(Member::SCC_OPTIONS))],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'spouse_name' => ['nullable', 'string', 'max:255'],
            'number_of_children' => ['nullable', 'integer', 'min:0'],
            'children_names' => ['nullable', 'string'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_relationship' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
        ]);

        // Store contact identifiers in one canonical form. This supports
        // duplicate protection, imports, family matching, and SMS delivery.
        $validated['email'] = mb_strtolower($validated['email']);
        $validated['phone'] = PhoneNumber::normalize($validated['phone']);
        $validated['alternative_phone'] = filled($validated['alternative_phone'] ?? null)
            ? PhoneNumber::normalize($validated['alternative_phone'])
            : null;

        MemberPhoneGuard::ensureAvailable([
            'phone' => $validated['phone'],
            'alternative_phone' => $validated['alternative_phone'],
        ]);

        $member = Member::create([
            ...$validated,
            'membership_status' => 'member',
            'must_change_password' => false,
            // A registration is active immediately. This flag simply places it
            // in the staff review list; it does not block login or access.
            'needs_review' => true,
        ]);

        // A family invitation may have been entered before this person had a
        // portal account. Link it now, while still requiring their approval.
        FamilyLinkMatcher::matchPendingInvitations($member);

        // Never let an email/SMS failure block registration itself —
        // log it and move on so the member still lands on the login page.
        try {
            $member->notify(new WelcomeMemberNotification);
        } catch (\Throwable $e) {
            Log::error('Welcome notification failed.', ['error' => $e->getMessage()]);
        }

        return redirect()->route('member.login')
            ->with('success', 'Registration successful! Please log in with your new credentials.');
    }

    public function logout(Request $request)
    {
        Auth::guard('member')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }

    /**
     * Resolve a member from an email address or an international/Ghana phone
     * number. An invalid phone returns null so it receives the same generic
     * error as an incorrect password and cannot leak account information.
     */
    private function memberForLogin(string $login): ?Member
    {
        $login = trim($login);

        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            return Member::query()
                ->whereRaw('LOWER(email) = ?', [mb_strtolower($login)])
                ->first();
        }

        try {
            $phone = PhoneNumber::normalize($login);
        } catch (\InvalidArgumentException) {
            return null;
        }

        return Member::query()
            ->where('phone_normalized', $phone)
            ->orWhere('phone', $phone)
            ->first();
    }
}
