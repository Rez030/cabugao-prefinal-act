<?php

namespace App\Http\Middleware;

use App\Models\Otp;
use Closure;
use Illuminate\Http\Request;

class EnsureOtpVerified
{
    public function handle(Request $request, Closure $next)
    {
        // Skip OTP verification for the OTP verification page itself
        if ($request->routeIs('otp.verify') || $request->routeIs('otp.verify.post')) {
            return $next($request);
        }

        if ($request->session()->get('otp_verified') === true) {
            return $next($request);
        }

        $user = $request->user();
        if ($user) {
            // Admins bypass OTP entirely
            if ($user->isAdmin()) {
                $request->session()->put('otp_verified', true);
                return $next($request);
            }

            // Guest users must verify OTP — send a new one if none pending
            $hasPendingOtp = Otp::where('email', $user->email)
                ->where('expires_at', '>', now())
                ->exists();

            if (! $hasPendingOtp) {
                // Auto-generate a new OTP and send it
                $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $otp = Otp::updateOrCreate(
                    ['email' => $user->email],
                    [
                        'code_hash'   => \Hash::make($code),
                        'expires_at'  => now()->addMinutes(10),
                    ]
                );
                $user->notify(new \App\Notifications\OtpCodeNotification($code));
            }
        }

        return redirect()->route('otp.verify');
    }
}
