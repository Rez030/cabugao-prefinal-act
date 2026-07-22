<?php

namespace App\Http\Controllers\Auth;

use \App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Otp;
use App\Notifications\LoginNotification;
use App\Notifications\OtpCodeNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // Admins skip OTP — go straight to admin dashboard
        if ($user->isAdmin()) {
            $request->session()->put('otp_verified', true);
            $request->session()->put('auth_token', $user->createToken('calendar_access')->plainTextToken);
            return redirect()->route('admin.dashboard');
        }

        try {
            $user->notify(new LoginNotification());
        } catch (\Throwable $e) {
            report($e);
        }

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        Otp::create([
            'email' => $user->email,
            'code_hash' => \Hash::make($code),
            'expires_at' => now()->addMinutes(10),
        ]);

        try {
            $user->notify(new OtpCodeNotification($code));
        } catch (\Throwable $e) {
            report($e);
        }

        $request->session()->put('otp_verified', false);
        $request->session()->put('auth_email', $user->email);

        return redirect()->route('otp.verify');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
