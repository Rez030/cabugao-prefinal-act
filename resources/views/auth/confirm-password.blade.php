@extends('auth._layout', [
    'title' => 'Confirm Password',
    'badge' => 'Security',
    'heading' => 'Security Check',
    'subheading' => 'Confirm Password',
    'sub' => 'Please enter your password to continue.',
    'visualTitle' => 'Confirm your <em>identity</em>',
    'visualSub' => "We need to verify it's you before making changes to your account.",
])

@section('form')
<form method="POST" action="{{ route('password.confirm') }}">
    @csrf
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
                <input type="password" name="password" id="password" placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;" required autofocus>
                <button type="button" class="input-eye-btn" onclick="togglePass()">
                    <i class="fa-regular fa-eye" id="eye-icon"></i>
                </button>
            </div>
            @error('password')<small class="error-small">{{ $message }}</small>@enderror
        </div>
    </div>
    <button type="submit" class="submit-btn">Confirm</button>
</form>
@endsection

@section('footer')
<p class="form-footer"><a href="{{ route('dashboard') }}">&#8592; Back to dashboard</a></p>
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
