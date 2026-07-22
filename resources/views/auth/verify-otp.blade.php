@extends('auth._layout', [
    'title' => 'Verify OTP',
    'badge' => 'Two-Factor Auth',
    'heading' => 'Verification',
    'subheading' => 'Enter your OTP code',
    'sub' => 'We sent a 6-digit code to your email address.',
    'visualTitle' => 'One more <em>step</em><br>to verify',
    'visualSub' => 'Check your email for a 6-digit verification code.',
])

@section('form')
<form method="POST" action="{{ route('otp.verify') }}">
    @csrf
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;">
        <span style="padding:8px 12px;border-radius:999px;background:#FEF9E7;border:1px solid rgba(184,154,46,.18);color:#9A7F20;font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;">1. Login</span>
        <span style="padding:8px 12px;border-radius:999px;background:#FEF9E7;border:1px solid rgba(184,154,46,.18);color:#9A7F20;font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;">2. Email</span>
        <span style="padding:8px 12px;border-radius:999px;background:#B89A2E;color:#fff;font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;box-shadow:0 4px 14px rgba(184,154,46,.18);">3. OTP</span>
        <span style="padding:8px 12px;border-radius:999px;background:#F5F4F0;border:1px solid #EDEBE6;color:#9C9588;font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;">4. Access</span>
    </div>
    <div class="field-group">
        <label class="field-label">OTP Code</label>
        <div class="field">
            <div class="input-wrap">
                <input type="text" name="otp" maxlength="6" pattern="\d{6}" autocomplete="one-time-code" placeholder="000000" required autofocus class="otp-input">
            </div>
            @error('otp')<small class="error-small">{{ $message }}</small>@enderror
        </div>
    </div>
    <button type="submit" class="submit-btn">Verify Code</button>
</form>
@endsection

@section('below_form')
<div class="cred-hint">
    <strong>Note:</strong> The OTP code expires after 10 minutes.
</div>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:14px;">
    <div style="padding:12px;border:1px solid #EDEBE6;border-radius:10px;background:#fff;">
        <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:#9C9588;font-weight:700;margin-bottom:6px;">Step 1</div>
        <div style="font-size:.82rem;color:#57534E;line-height:1.5;">Open your inbox and find the code.</div>
    </div>
    <div style="padding:12px;border:1px solid #EDEBE6;border-radius:10px;background:#fff;">
        <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:#9C9588;font-weight:700;margin-bottom:6px;">Step 2</div>
        <div style="font-size:.82rem;color:#57534E;line-height:1.5;">Enter the 6 digits exactly as shown.</div>
    </div>
    <div style="padding:12px;border:1px solid #EDEBE6;border-radius:10px;background:#fff;">
        <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:#9C9588;font-weight:700;margin-bottom:6px;">Step 3</div>
        <div style="font-size:.82rem;color:#57534E;line-height:1.5;">You’ll be sent to the dashboard instantly.</div>
    </div>
</div>
@endsection

@section('footer')
<p class="form-footer">Didn't receive a code? <a href="{{ route('login') }}">Back to login</a></p>
@endsection
