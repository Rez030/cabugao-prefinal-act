@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <p class="eyebrow">Account</p>
        <h1>Profile</h1>
    </div>
</div>

<div class="pf-grid">
    {{-- Profile Info --}}
    <div class="pf-card">
        <div class="pf-card-header">
            <div class="pf-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <h3 class="pf-card-title">Personal Information</h3>
        </div>
        <div class="pf-card-body">
            @if(session('success'))
                <div class="pf-alert pf-alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="pf-field">
                    <label class="pf-label">Name</label>
                    <input type="text" name="name" class="pf-input" value="{{ old('name', $user->name) }}" required>
                    @error('name')<small class="pf-error">{{ $message }}</small>@enderror
                </div>

                <div class="pf-field">
                    <label class="pf-label">Email</label>
                    <input type="email" name="email" class="pf-input" value="{{ old('email', $user->email) }}" required>
                    @error('email')<small class="pf-error">{{ $message }}</small>@enderror
                </div>

                @if($mustVerifyEmail && !$user->hasVerifiedEmail())
                    <div class="pf-alert pf-alert-warning">
                        Your email address is unverified.
                        <form method="POST" action="{{ route('verification.send') }}" style="display:inline">
                            @csrf
                            <button type="submit" class="pf-link-btn">Resend verification link</button>
                        </form>
                    </div>
                @endif

                <button type="submit" class="pf-btn pf-btn-primary">Save Changes</button>
            </form>
        </div>
    </div>

    {{-- Password --}}
    <div class="pf-card">
        <div class="pf-card-header">
            <div class="pf-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>
            <h3 class="pf-card-title">Update Password</h3>
        </div>
        <div class="pf-card-body">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="pf-field">
                    <label class="pf-label">Current Password</label>
                    <input type="password" name="current_password" class="pf-input" required>
                    @error('current_password')<small class="pf-error">{{ $message }}</small>@enderror
                </div>

                <div class="pf-field">
                    <label class="pf-label">New Password</label>
                    <input type="password" name="password" class="pf-input" required>
                    @error('password')<small class="pf-error">{{ $message }}</small>@enderror
                </div>

                <div class="pf-field">
                    <label class="pf-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="pf-input" required>
                </div>

                <button type="submit" class="pf-btn pf-btn-primary">Update Password</button>
            </form>
        </div>
    </div>

    {{-- Danger Zone --}}
    <div class="pf-card pf-card--danger">
        <div class="pf-card-header">
            <div class="pf-card-icon" style="background:rgba(240,112,112,.08);color:#F07070;border-color:rgba(240,112,112,.2)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <h3 class="pf-card-title">Delete Account</h3>
        </div>
        <div class="pf-card-body">
            <p class="pf-danger-text">Permanently delete your account and all associated data. This action cannot be undone.</p>
            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account? This cannot be undone.')">
                @csrf
                @method('DELETE')

                <div class="pf-field">
                    <label class="pf-label">Confirm with your password</label>
                    <input type="password" name="password" class="pf-input" required placeholder="Enter your password">
                    @error('password')<small class="pf-error">{{ $message }}</small>@enderror
                </div>

                <button type="submit" class="pf-btn pf-btn-danger">Delete Account</button>
            </form>
        </div>
    </div>
</div>

<style>
.pf-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(380px,1fr));gap:18px}
.pf-card{background:var(--surface);border:1px solid var(--border-soft);border-radius:var(--radius-md);overflow:hidden;transition:border-color .25s}
.pf-card:hover{border-color:var(--border)}
.pf-card--danger{border-color:rgba(240,112,112,.2)}
.pf-card-header{display:flex;align-items:center;gap:12px;padding:18px 22px;border-bottom:1px solid var(--border-soft);background:rgba(255,255,255,.015)}
.pf-card-icon{width:36px;height:36px;border-radius:8px;background:var(--gold-dim);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--gold);flex-shrink:0}
.pf-card-title{font-family:'Playfair Display',serif;font-size:1.05rem;color:var(--text-primary)}
.pf-card-body{padding:22px 24px}
.pf-field{margin-bottom:18px}
.pf-label{display:block;font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;font-weight:600;color:var(--text-muted);margin-bottom:6px}
.pf-input{width:100%;padding:12px 14px;background:var(--bg-primary);border:1px solid var(--border-soft);border-radius:var(--radius-sm);color:var(--text-primary);font-family:'Inter',sans-serif;font-size:.9rem;transition:border-color .2s,box-shadow .2s}
.pf-input:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(201,168,76,.12)}
.pf-error{font-size:.78rem;color:#F07070;display:block;margin-top:4px}
.pf-btn{display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border:none;border-radius:var(--radius-sm);font-family:'Inter',sans-serif;font-size:.82rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;cursor:pointer;transition:all .2s ease}
.pf-btn-primary{background:var(--gold);color:var(--navy);box-shadow:0 3px 12px rgba(201,168,76,.25)}
.pf-btn-primary:hover{background:var(--gold-light);box-shadow:0 5px 20px rgba(201,168,76,.35);transform:translateY(-1px)}
.pf-btn-danger{background:rgba(240,112,112,.1);color:#F07070;border:1px solid rgba(240,112,112,.25)}
.pf-btn-danger:hover{background:rgba(240,112,112,.18);border-color:rgba(240,112,112,.4)}
.pf-alert{padding:12px 16px;border-radius:var(--radius-sm);font-size:.85rem;margin-bottom:18px}
.pf-alert-success{background:rgba(5,150,105,.06);border:1px solid rgba(5,150,112,.2);color:#059669}
.pf-alert-warning{background:rgba(217,119,6,.06);border:1px solid rgba(217,119,6,.2);color:#92400E}
.pf-link-btn{background:none;border:none;color:var(--gold);text-decoration:underline;cursor:pointer;font-size:inherit;padding:0;font-family:inherit}
.pf-danger-text{font-size:.88rem;color:var(--text-muted);margin-bottom:18px;line-height:1.5}
@media(max-width:600px){.pf-grid{grid-template-columns:1fr}.pf-card-body{padding:18px 16px}}
</style>
@endsection
