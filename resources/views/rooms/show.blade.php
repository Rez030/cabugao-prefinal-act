@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <p class="eyebrow">Operations</p>
        <h1>Room {{ $room->room_number }}</h1>
    </div>
    <div class="rs-actions">
        <a class="button button-outline-gold" href="{{ route('rooms.edit', $room) }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit
        </a>
        <a class="button button-ghost" href="{{ route('rooms.index') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            All Rooms
        </a>
    </div>
</div>

{{-- ── Status Banner ── --}}
@php
    $statusColors = [
        'available'   => ['bg' => 'rgba(111,207,151,.10)', 'border' => 'rgba(111,207,151,.35)', 'text' => '#6FCF97'],
        'occupied'    => ['bg' => 'rgba(201,168,76,.10)',  'border' => 'rgba(201,168,76,.35)',  'text' => 'var(--gold)'],
        'maintenance' => ['bg' => 'rgba(240,112,112,.10)', 'border' => 'rgba(240,112,112,.35)', 'text' => '#F07070'],
    ];
    $sc = $statusColors[$room->status] ?? $statusColors['available'];
@endphp
<div class="rs-status-banner" style="background:{{ $sc['bg'] }};border-color:{{ $sc['border'] }};color:{{ $sc['text'] }}">
    <span class="status-badge status-{{ $room->status }}">{{ ucfirst($room->status) }}</span>
    <span class="rs-status-sub">Floor {{ $room->floor }}</span>
</div>

{{-- ── Detail Grid ── --}}
<div class="rs-grid">
    <div class="rs-card">
        <div class="rs-card-header">
            <div class="rs-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            </div>
            <h3 class="rs-card-title">Room Type</h3>
        </div>
        <div class="rs-card-body">
            <div class="rs-detail-row">
                <span class="rs-detail-label">Type</span>
                <span class="rs-detail-value">{{ $room->roomType->name ?? '—' }}</span>
            </div>
            @if($room->roomType?->description)
            <div class="rs-detail-row">
                <span class="rs-detail-label">Description</span>
                <span class="rs-detail-value">{{ $room->roomType->description }}</span>
            </div>
            @endif
            @if($room->roomType?->max_occupancy)
            <div class="rs-detail-row">
                <span class="rs-detail-label">Max Occupancy</span>
                <span class="rs-detail-value gold-text">{{ $room->roomType->max_occupancy }} guests</span>
            </div>
            @endif
        </div>
    </div>

    <div class="rs-card">
        <div class="rs-card-header">
            <div class="rs-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <h3 class="rs-card-title">Pricing</h3>
        </div>
        <div class="rs-card-body">
            <div class="rs-detail-row">
                <span class="rs-detail-label">Rate / Night</span>
                <span class="rs-detail-value rs-price-val mono">₱{{ number_format($room->roomType->base_price ?? 0, 2) }}</span>
            </div>
        </div>
    </div>
</div>

<style>
.rs-actions{display:flex;flex-wrap:wrap;gap:10px}

.rs-status-banner{
    display:flex;align-items:center;gap:12px;flex-wrap:wrap;
    padding:16px 22px;border:1px solid;border-radius:var(--radius-md);margin-bottom:28px;
}
.rs-status-sub{font-size:.85rem;opacity:.8}

.rs-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px}

.rs-card{
    background:var(--surface);border:1px solid var(--border-soft);
    border-radius:var(--radius-md);overflow:hidden;transition:border-color .25s ease;
}
.rs-card:hover{border-color:var(--border)}

.rs-card-header{
    display:flex;align-items:center;gap:12px;
    padding:18px 22px;border-bottom:1px solid var(--border-soft);background:rgba(255,255,255,.015);
}
.rs-card-icon{
    width:36px;height:36px;border-radius:8px;background:var(--gold-dim);
    border:1px solid var(--border);display:flex;align-items:center;justify-content:center;
    color:var(--gold);flex-shrink:0;
}
.rs-card-title{font-family:'Playfair Display',serif;font-size:1.05rem;color:var(--text-primary)}

.rs-card-body{padding:20px 22px}

.rs-detail-row{
    display:flex;align-items:center;justify-content:space-between;
    padding:10px 0;border-bottom:1px solid var(--border-soft);
}
.rs-detail-row:last-child{border-bottom:none}
.rs-detail-label{font-size:.78rem;color:var(--text-muted);font-weight:500}
.rs-detail-value{font-size:.90rem;color:var(--text-primary);font-weight:500;text-align:right;max-width:60%}
.rs-price-val{font-family:'Playfair Display',serif !important;font-size:1.3rem !important;color:var(--gold) !important;font-weight:700 !important}

@media(max-width:700px){
    .rs-actions{flex-direction:column;align-items:stretch}
    .rs-grid{grid-template-columns:1fr}
}
</style>
@endsection