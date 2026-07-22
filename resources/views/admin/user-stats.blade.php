@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="db-hero">
        <div>
            <span class="eyebrow">Admin</span>
            <h1 class="db-hero-h1">User Statistics</h1>
            <p class="db-hero-sub">Overview of registered users and their roles.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="button-outline-gold">
            <i class="fa-solid fa-arrow-left"></i> Back to Users
        </a>
    </div>

    <div class="db-stats">
        @php
        $statCards = [
            ['label' => 'Total Users', 'value' => $stats['total'], 'sub' => 'registered accounts', 'icon' => 'fa-users', 'bg' => '#dbeafe', 'color' => '#1d4ed8'],
            ['label' => 'Admins', 'value' => $stats['admins'], 'sub' => 'staff accounts', 'icon' => 'fa-user-shield', 'bg' => '#fef3c7', 'color' => '#92400e'],
            ['label' => 'Guests', 'value' => $stats['guests'], 'sub' => 'guest accounts', 'icon' => 'fa-user', 'bg' => '#d1fae5', 'color' => '#065f46'],
        ];
        @endphp
        @foreach($statCards as $s)
        <div class="db-stat">
            <div class="db-stat-icon" style="background: {{ $s['bg'] }}; color: {{ $s['color'] }};">
                <i class="fa-solid {{ $s['icon'] }}"></i>
            </div>
            <div class="db-stat-body">
                <div class="db-stat-label">{{ $s['label'] }}</div>
                <div class="db-stat-value">{{ $s['value'] }}</div>
                <div class="db-stat-sub">{{ $s['sub'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Admin vs Guest ratio --}}
    @if($stats['total'] > 0)
    @php
        $adminPct = round(($stats['admins'] / $stats['total']) * 100);
        $guestPct = 100 - $adminPct;
    @endphp
    <div class="db-occ-bar-wrap">
        <div class="db-occ-bar-header">
            <div class="db-occ-bar-label">Role Distribution</div>
            <div class="db-occ-bar-pct">{{ $stats['admins'] }} admin{{ $stats['admins'] != 1 ? 's' : '' }} / {{ $stats['guests'] }} guest{{ $stats['guests'] != 1 ? 's' : '' }}</div>
        </div>
        <div class="db-occ-track">
            <div class="db-occ-fill" style="width: {{ $adminPct }}%; background: linear-gradient(90deg, var(--gold), rgba(184,154,46,.4));"></div>
        </div>
        <div class="db-occ-legend">
            <span><div class="db-occ-dot" style="background: var(--gold);"></div> Admins ({{ $adminPct }}%)</span>
            <span><div class="db-occ-dot" style="background: var(--success);"></div> Guests ({{ $guestPct }}%)</span>
        </div>
    </div>
    @endif

    <div class="db-section-header">
        <h2 class="db-section-title">Recent Users</h2>
        <span class="hero-pill"><i class="fa-solid fa-clock-rotate-left" style="color:var(--gold);font-size:.75rem;"></i> Latest {{ $recentUsers->count() }}</span>
    </div>

    @if($recentUsers->count() > 0)
    <div class="db-bookings-list">
        @foreach($recentUsers as $u)
        <div class="db-booking-row" style="grid-template-columns: 2.5fr 1fr 1.2fr;">
            <div class="db-booking-room">
                <div class="db-booking-room-icon">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div>
                    <div class="db-booking-room-num">{{ $u->name }}</div>
                    <div class="db-booking-type">{{ $u->email }}</div>
                </div>
            </div>
            <div>
                <span class="status-badge status-{{ $u->role === 'admin' ? 'confirmed' : 'reserved' }}">{{ ucfirst($u->role) }}</span>
            </div>
            <div class="db-booking-dates">
                <i class="fa-regular fa-clock"></i>
                Joined {{ $u->created_at->diffForHumans() }}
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
@endsection
