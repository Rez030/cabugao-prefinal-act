@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="db-hero">
        <div>
            <span class="eyebrow">Admin</span>
            <h1 class="db-hero-h1">Users Management</h1>
            <p class="db-hero-sub">Manage user accounts and permissions.</p>
        </div>
    </div>

    @if($users->count() > 0)
        <div class="db-bookings-list">
            @foreach($users as $user)
            <div class="db-booking-row">
                <div class="db-booking-room">
                    <div class="db-booking-room-icon" style="background: var(--bg-tertiary);">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <div class="db-booking-room-num">{{ $user->name }}</div>
                        <div class="db-booking-type">{{ $user->email }}</div>
                    </div>
                </div>
                <div class="db-booking-dates">
                    <i class="fa-solid fa-clock"></i>
                    Joined {{ $user->created_at->diffForHumans() }}
                </div>
                <div>
                    <span class="status-badge {{ $user->role === 'admin' ? 'status-confirmed' : 'status-reserved' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <div>
                    <span class="db-booking-link">{{ $user->bookings()->count() }} bookings</span>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="db-empty">
            <i class="fa-solid fa-users empty-state-icon"></i>
            <h3>No users found</h3>
            <p>Users will appear here once they register.</p>
        </div>
    @endif
</div>

<style>
.admin-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 24px;
}
</style>
@endsection
