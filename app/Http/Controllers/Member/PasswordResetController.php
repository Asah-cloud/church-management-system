<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MemberPasswordResetCode;
use App\Notifications\PasswordResetCodeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Provides SMS-based password recovery for member accounts.
 *
 * Reset codes are short-lived and hashed before storage. The outward response
 * is deliberately identical for known and unknown emails to protect privacy.
 */
class PasswordResetController extends Controller
{
    private const CODE_EXPIRY_MINUTES = 15;

    private const MAX_CODE_ATTEMPTS = 5;

    public function showRequestForm()
    {
        return view('member.auth.forgot-password');
    }

    public function sendResetCode(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = Str::lower($validated['email']);
        $rateLimitKey = 'member-password-reset-request:'.sha1($email.'|'.$request->ip());

        // Always return the same response so the form cannot be used to discover member accounts.
        $status = 'If that email belongs to a member, a reset code has been sent by SMS.';

        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            return redirect()->route('member.password.reset', ['email' => $email])
                ->with('status', $status);
        }

        RateLimiter::hit($rateLimitKey, 60);

        $member = Member::query()->where('email', $email)->first();

        if ($member) {
            // Replacing the old record means only the newest SMS code works.
            // The code is hashed with the same mechanism used for passwords.
            $code = (string) random_int(100000, 999999);

            MemberPasswordResetCode::updateOrCreate(
                ['email' => $email],
                [
                    'code' => Hash::make($code),
                    'expires_at' => now()->addMinutes(self::CODE_EXPIRY_MINUTES),
                    'attempts' => 0,
                ],
            );

            try {
                $member->notify(new PasswordResetCodeNotification($code));
            } catch (\Throwable $exception) {
                Log::error('Password reset SMS notification failed.', [
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()->route('member.password.reset', ['email' => $email])
            ->with('status', $status);
    }

    public function showResetForm(Request $request)
    {
        return view('member.auth.reset-password', [
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $email = Str::lower($validated['email']);

        // Lock the row so simultaneous submissions cannot consume one code
        // twice before the successful request removes it.
        $wasReset = DB::transaction(function () use ($email, $validated): bool {
            $resetCode = MemberPasswordResetCode::query()
                ->where('email', $email)
                ->lockForUpdate()
                ->first();

            if (! $resetCode || $resetCode->expires_at->isPast() || $resetCode->attempts >= self::MAX_CODE_ATTEMPTS) {
                return false;
            }

            if (! Hash::check($validated['code'], $resetCode->code)) {
                $resetCode->increment('attempts');

                return false;
            }

            $member = Member::query()->where('email', $email)->first();

            if (! $member) {
                $resetCode->delete();

                return false;
            }

            // Changing the remember token invalidates remembered sessions that
            // may still exist with the former password credentials.
            $member->forceFill([
                'password' => $validated['password'],
                'must_change_password' => false,
                'remember_token' => Str::random(60),
            ])->save();

            $resetCode->delete();

            return true;
        });

        if (! $wasReset) {
            return back()->withErrors([
                'code' => 'The reset code is invalid, expired, or has been used too many times.',
            ])->onlyInput('email');
        }

        return redirect()->route('member.login')
            ->with('success', 'Your password has been reset. Please sign in.');
    }

    public function showChangePasswordForm()
    {
        return view('member.auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $member = $request->user('member');

        if (! Hash::check($validated['current_password'], $member->password)) {
            return back()->withErrors([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        $member->forceFill([
            'password' => $validated['password'],
            'must_change_password' => false,
            'remember_token' => Str::random(60),
        ])->save();

        $request->session()->regenerate();

        return redirect()->route('member.dashboard')
            ->with('success', 'Your password has been changed.');
    }
}
