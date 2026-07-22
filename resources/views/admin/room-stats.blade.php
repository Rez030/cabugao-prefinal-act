@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="db-hero">
        <div>
            <span class="eyebrow">Admin</span>
            <h1 class="db-hero-h1">Room Statistics</h1>
            <p class="db-hero-sub">Room availability breakdown by type and status.</p>
        </div>
        <a href="{{ route('admin.rooms.index') }}" class="button-outline-gold">
            <i class="fa-solid fa-arrow-left"></i> Back to Rooms
        </a>
    </div>

    <div style="margin-bottom:18px;padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:linear-gradient(180deg,var(--surface),rgba(255,255,255,.96));">
        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center;">
            <div>
                <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:var(--text-muted);font-weight:700;margin-bottom:6px;">Live Health</div>
                <div style="font-size:1rem;font-weight:700;color:var(--text-primary);">Availability is computed from bookings and room state.</div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <span class="hero-pill">{{ $stats['available'] }} open</span>
                <span class="hero-pill">{{ $stats['occupied'] }} occupied</span>
                <span class="hero-pill">{{ $stats['maintenance'] }} maintenance</span>
            </div>
        </div>
    </div>

    <div class="db-stats">
        @php
        $statCards = [
            ['label' => 'Total Rooms', 'value' => $stats['total'], 'sub' => 'across all types', 'icon' => 'fa-door-open', 'bg' => '#dbeafe', 'color' => '#1d4ed8'],
            ['label' => 'Available', 'value' => $stats['available'], 'sub' => 'ready for guests', 'icon' => 'fa-check', 'bg' => '#d1fae5', 'color' => '#065f46'],
            ['label' => 'Occupied', 'value' => $stats['occupied'], 'sub' => 'currently in use', 'icon' => 'fa-bed', 'bg' => '#fef3c7', 'color' => '#92400e'],
            ['label' => 'Maintenance', 'value' => $stats['maintenance'], 'sub' => 'under repair', 'icon' => 'fa-wrench', 'bg' => '#fee2e2', 'color' => '#991b1b'],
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

    {{-- Occupancy bar --}}
    @php
        $occPct = $stats['total'] > 0 ? round(($stats['occupied'] / $stats['total']) * 100) : 0;
    @endphp
    <div class="db-occ-bar-wrap">
        <div class="db-occ-bar-header">
            <div class="db-occ-bar-label">Overall Occupancy</div>
            <div class="db-occ-bar-pct">{{ $occPct }}%</div>
        </div>
        <div class="db-occ-track">
            <div class="db-occ-fill" style="width: {{ $occPct }}%;"></div>
        </div>
        <div class="db-occ-legend">
            <span><div class="db-occ-dot" style="background: #10b981;"></div> Available ({{ $stats['available'] }})</span>
            <span><div class="db-occ-dot" style="background: #f59e0b;"></div> Occupied ({{ $stats['occupied'] }})</span>
            <span><div class="db-occ-dot" style="background: #dc2626;"></div> Maintenance ({{ $stats['maintenance'] }})</span>
        </div>
    </div>

    <div class="db-section-header">
        <h2 class="db-section-title">Rooms by Type</h2>
        <span class="hero-pill"><i class="fa-solid fa-layer-group" style="color:var(--gold);font-size:.75rem;"></i> {{ $roomsByType->count() }} types</span>
    </div>

    @if($roomsByType->count() > 0)
    <div class="rt-grid">
        @foreach($roomsByType as $type)
        @php
            $pct = $stats['total'] > 0 ? round(($type->rooms_count / $stats['total']) * 100) : 0;
        @endphp
        <div class="rt-card" style="cursor: default;">
            <div class="rt-card-body">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <div class="rt-card-name">{{ $type->name }}</div>
                    <span class="rt-meta-pill"><i class="fa-solid fa-door-open"></i> {{ $type->rooms_count }}</span>
                </div>
                <div class="db-occ-track" style="margin-bottom:6px;">
                    <div class="db-occ-fill" style="width: {{ $pct }}%; background: linear-gradient(90deg, var(--primary), rgba(37,99,235,.4));"></div>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:.72rem;color:var(--text-muted);">
                    <span>{{ $pct }}% of total</span>
                    <span style="font-family:'JetBrains Mono',monospace;color:var(--gold);font-weight:600;">₱{{ number_format($type->base_price, 0) }}/night</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="db-empty">
        <i class="fa-solid fa-layer-group empty-state-icon"></i>
        <h3>No room types found</h3>
        <p>Room types will appear here once they are created.</p>
    </div>
    @endif
</div>
@endsection
