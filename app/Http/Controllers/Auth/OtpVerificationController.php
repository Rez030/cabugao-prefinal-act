<?php

namespace App\Http\Controllers\Auth;

use \App\Http\Controllers\Controller;
use App\Models\Otp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;

class OtpVerificationController extends Controller
{
    public function show()
    {
        return View::make('auth.verify-otp');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $email = $request->session()->get('auth_email') ?? $request->user()?->email;

        if (! $email) {
            return back()->withErrors(['otp' => 'No pending verification. Please log in again.']);
        }

        $otp = Otp::where('email', $email)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $otp || ! Hash::check($request->otp, $otp->code_hash)) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        $otp->delete();
        $request->session()->put('otp_verified', true);
        $request->session()->forget('auth_email');

        // Create a Sanctum token so the calendar page can make API calls
        $user = \App\Models\User::where('email', $email)->first();
        if ($user) {
            $token = $user->createToken('calendar_access')->plainTextToken;
            $request->session()->put('auth_token', $token);
        }

        // Redirect based on user role
        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('welcome');
    }
}
