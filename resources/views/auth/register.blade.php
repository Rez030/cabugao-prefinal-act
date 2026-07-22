@extends('auth._layout', [
    'title' => 'Register',
    'badge' => 'New Account',
    'heading' => 'Create Account',
    'subheading' => 'Set up your account',
    'sub' => 'Fill in your details to get started.',
    'visualTitle' => 'Begin your <em>journey</em><br>with InnKeep',
    'visualSub' => 'Create your account and start managing reservations with style.',
])

@section('form')
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="field-group">
        <label class="field-label">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Full Name
        </label>
        <div class="field">
            <div class="input-wrap">
                <span class="input-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </span>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" required autofocus>
            </div>
            @error('name')<small class="error-small">{{ $message }}</small>@enderror
        </div>
    </div>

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
                <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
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
                <button type="button" class="input-eye-btn" onclick="togglePass('password','eye-icon')">
                    <i class="fa-regular fa-eye" id="eye-icon"></i>
                </button>
            </div>
            @error('password')<small class="error-small">{{ $message }}</small>@enderror
        </div>
    </div>

    <div class="field-group">
        <label class="field-label">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Confirm Password
        </label>
        <div class="field">
            <div class="input-wrap">
                <span class="input-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <input type="password" name="password_confirmation" placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;" required>
            </div>
        </div>
    </div>

    <button type="submit" class="submit-btn">Create Account</button>
</form>
@endsection

@section('footer')
<p class="form-footer">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection

@section('below_form')
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:14px;">
    <div style="padding:12px;border:1px solid #EDEBE6;border-radius:10px;background:#fff;">
        <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:#9C9588;font-weight:700;margin-bottom:6px;">Create Once</div>
        <div style="font-size:.82rem;color:#57534E;line-height:1.5;">Use one account for bookings and receipts.</div>
    </div>
    <div style="padding:12px;border:1px solid #EDEBE6;border-radius:10px;background:#fff;">
        <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:#9C9588;font-weight:700;margin-bottom:6px;">Stay Ready</div>
        <div style="font-size:.82rem;color:#57534E;line-height:1.5;">Your details stay ready for faster checkout.</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePass(inputId, iconId) {
    const p = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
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
