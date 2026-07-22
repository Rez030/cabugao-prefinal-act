@extends('auth._layout', [
    'title' => 'Forgot Password',
    'badge' => 'Account Recovery',
    'heading' => 'Password Recovery',
    'subheading' => 'Reset your password',
    'sub' => "Enter your email and we'll send a link to reset your password.",
    'visualTitle' => 'Forgot your <em>password?</em>',
    'visualSub' => "No worries. Enter your email and we'll send you a reset link.",
])

@section('form')
<form method="POST" action="{{ route('password.email') }}">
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
    <button type="submit" class="submit-btn">Send Reset Link</button>
</form>
@endsection

@section('footer')
<p class="form-footer"><a href="{{ route('login') }}">&#8592; Back to login</a></p>
@endsection
