@extends('auth._layout', [
    'title' => 'Verify Email',
    'badge' => 'Verification',
    'heading' => 'Email Verification',
    'subheading' => 'Check your email',
    'sub' => "We've sent a verification link to your email address. Click the link to verify your account.",
    'visualTitle' => 'Verify your <em>email</em>',
    'visualSub' => "We've sent a verification link to your email address. Check your inbox.",
])

@section('form')
<div class="icon-circle">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
</div>
<form method="POST" action="{{ route('verification.send') }}">
    @csrf
    <button type="submit" class="submit-btn">Resend Verification Email</button>
</form>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="submit-btn-outline">Sign Out</button>
</form>
@endsection
