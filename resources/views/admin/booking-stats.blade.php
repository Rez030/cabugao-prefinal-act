@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="db-hero">
        <div>
            <span class="eyebrow">Admin</span>
            <h1 class="db-hero-h1">Booking Statistics</h1>
            <p class="db-hero-sub">Overview of all booking statuses and monthly revenue.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="button-outline-gold">
            <i class="fa-solid fa-arrow-left"></i> Back to Bookings
        </a>
    </div>

    <div class="db-stats">
        @php
        $statCards = [
            ['label' => 'Total Bookings', 'value' => $stats['total'], 'sub' => 'all time', 'icon' => 'fa-calendar', 'bg' => '#dbeafe', 'color' => '#1d4ed8'],
            ['label' => 'Pending', 'value' => $stats['reserved'], 'sub' => 'awaiting approval', 'icon' => 'fa-clock', 'bg' => '#fef3c7', 'color' => '#92400e'],
            ['label' => 'Confirmed', 'value' => $stats['confirmed'], 'sub' => 'ready for check-in', 'icon' => 'fa-check-circle', 'bg' => '#d1fae5', 'color' => '#065f46'],
            ['label' => 'Checked In', 'value' => $stats['checked_in'], 'sub' => 'currently staying', 'icon' => 'fa-bed', 'bg' => '#ede9fe', 'color' => '#5b21b6'],
            ['label' => 'Checked Out', 'value' => $stats['checked_out'], 'sub' => 'completed', 'icon' => 'fa-right-from-bracket', 'bg' => '#e0e7ff', 'color' => '#3730a3'],
            ['label' => 'Cancelled', 'value' => $stats['cancelled'], 'sub' => 'no-show / cancelled', 'icon' => 'fa-xmark-circle', 'bg' => '#fee2e2', 'color' => '#991b1b'],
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

    <div class="db-section-header">
        <h2 class="db-section-title">Monthly Revenue</h2>
        <span class="hero-pill"><i class="fa-solid fa-chart-line" style="color:var(--gold);font-size:.75rem;"></i> Last 6 months</span>
    </div>

    @if(collect($monthlyRevenue)->sum('revenue') > 0)
    @php
        $maxRevenue = collect($monthlyRevenue)->max('revenue') ?: 1;
    @endphp
    <div class="db-chart-card">
        <div class="db-chart-grid">
            @foreach($monthlyRevenue as $m)
            @php
                $pct = $maxRevenue > 0 ? round(($m['revenue'] / $maxRevenue) * 100) : 0;
            @endphp
            <div class="db-chart-col">
                <div class="db-chart-val">₱{{ number_format($m['revenue'], 0) }}</div>
                <div class="db-chart-bar-wrap">
                    <div class="db-chart-bar" style="height: {{ max($pct, 2) }}%;"></div>
                </div>
                <div class="db-chart-label">{{ $m['month'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="db-empty">
        <i class="fa-solid fa-chart-bar empty-state-icon"></i>
        <h3>No revenue data yet</h3>
        <p>Revenue will appear here once bookings are checked out.</p>
    </div>
    @endif
</div>

<style>
.db-chart-card {
    background: var(--surface);
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-md);
    padding: 28px 24px 20px;
    margin-bottom: 28px;
}
.db-chart-grid {
    display: flex;
    gap: 12px;
    align-items: flex-end;
}
.db-chart-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}
.db-chart-val {
    font-family: 'JetBrains Mono', monospace;
    font-size: .72rem;
    font-weight: 600;
    color: var(--gold);
    white-space: nowrap;
}
.db-chart-bar-wrap {
    width: 100%;
    height: 140px;
    display: flex;
    align-items: flex-end;
    background: var(--bg-secondary);
    border-radius: var(--radius-sm);
    overflow: hidden;
}
.db-chart-bar {
    width: 100%;
    background: linear-gradient(180deg, var(--gold), rgba(184,154,46,.35));
    border-radius: var(--radius-sm) var(--radius-sm) 0 0;
    transition: height .5s ease;
    min-height: 2px;
}
.db-chart-label {
    font-size: .65rem;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: .06em;
    text-align: center;
    font-weight: 500;
}
</style>
@endsection
