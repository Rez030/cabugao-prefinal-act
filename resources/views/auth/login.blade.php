@extends('auth._layout', [
    'title' => 'Login',
    'badge' => 'Hotel Management',
    'heading' => 'Welcome Back',
    'subheading' => 'Sign in to your account',
    'sub' => 'Enter your credentials to access the dashboard.',
    'visualTitle' => 'Where <em>luxury</em><br>meets precision',
    'visualSub' => 'Manage reservations, guests, and rooms with elegance and efficiency.',
])

@section('form')
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="field-group">
        <label class="field-label">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            Email Address
        </label>
        <div class="field">
            <div class="input-wrap">
                <span class="input-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </span>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
            </div>
            @error('email')<small class="error-small">{{ $message }}</small>@enderror
        </div>
    </div>

    <div class="field-group">
        <label class="field-label">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Password
        </label>
        <div class="field">
            <div class="input-wrap">
                <span class="input-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <input type="password" name="password" id="password" placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;" required>
                <button type="button" class="input-eye-btn" onclick="togglePass()">
                    <i class="fa-regular fa-eye" id="eye-icon"></i>
                </button>
            </div>
            @error('password')<small class="error-small">{{ $message }}</small>@enderror
        </div>
    </div>

    <div class="remember-row">
        <label><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember me</label>
        <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
    </div>

    <button type="submit" class="submit-btn">Sign In</button>
</form>
@endsection

@section('below_form')
<div class="cred-hint">
    <strong>Demo:</strong> admin@example.com / password &nbsp;|&nbsp; guest@example.com / password
</div>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:14px;">
    <div style="padding:12px;border:1px solid #EDEBE6;border-radius:10px;background:#fff;">
        <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:#9C9588;font-weight:700;margin-bottom:6px;">Fast Access</div>
        <div style="font-size:.82rem;color:#57534E;line-height:1.5;">Jump back into bookings in seconds.</div>
    </div>
    <div style="padding:12px;border:1px solid #EDEBE6;border-radius:10px;background:#fff;">
        <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:#9C9588;font-weight:700;margin-bottom:6px;">Secure Login</div>
        <div style="font-size:.82rem;color:#57534E;line-height:1.5;">Protected by OTP and account checks.</div>
    </div>
    <div style="padding:12px;border:1px solid #EDEBE6;border-radius:10px;background:#fff;">
        <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:#9C9588;font-weight:700;margin-bottom:6px;">Live Status</div>
        <div style="font-size:.82rem;color:#57534E;line-height:1.5;">See room availability after sign in.</div>
    </div>
</div>
@endsection

@section('footer')
<p class="form-footer">Don't have an account? <a href="{{ route('register') }}">Create one</a></p>
@endsection

@push('scripts')
<script>
function togglePass() {
    const p = document.getElementById('password');
    const icon = document.getElementById('eye-icon');
    if (p.type === 'password') {
        p.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        p.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endpush
