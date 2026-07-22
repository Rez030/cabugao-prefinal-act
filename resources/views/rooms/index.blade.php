@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <p class="eyebrow">Operations</p>
        <h1>Rooms</h1>
    </div>
    <a class="button button-primary" href="{{ route('rooms.create') }}">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Room
    </a>
</div>

{{-- ── Filter Bar ──────────────────────────────────────────────── --}}
<form class="filter-bar" method="GET" action="{{ route('rooms.index') }}">
    <div class="filter-field">
        <span class="filter-label">Status</span>
        <div class="select-wrapper">
            <select name="status" id="filter-status">
                <option value="">All Statuses</option>
                <option value="available"   {{ request('status') === 'available'   ? 'selected' : '' }}>Available</option>
                <option value="occupied"    {{ request('status') === 'occupied'    ? 'selected' : '' }}>Occupied</option>
                <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
            <span class="select-chevron">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
        </div>
    </div>
    <div class="filter-field">
        <span class="filter-label">Room Type</span>
        <div class="select-wrapper">
            <select name="room_type" id="filter-type">
                <option value="">All Types</option>
                @foreach($roomTypes as $roomType)
                    <option value="{{ $roomType->id }}" {{ request('room_type') == $roomType->id ? 'selected' : '' }}>
                        {{ $roomType->name }}
                    </option>
                @endforeach
            </select>
            <span class="select-chevron">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
        </div>
    </div>
    <div class="filter-actions">
        <button class="btn-filter" type="submit">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
            Filter
        </button>
        @if(request('status') || request('room_type'))
            <a href="{{ route('rooms.index') }}" class="btn-clear">Clear</a>
        @endif
    </div>
</form>

{{-- ── Summary Chips ───────────────────────────────────────────── --}}
<div class="rooms-summary">
    @php
        $total      = $rooms->count();
        $available  = $rooms->where('status','available')->count();
        $occupied   = $rooms->where('status','occupied')->count();
        $maintenance= $rooms->where('status','maintenance')->count();
    @endphp
    <div class="summary-chip">
        <span class="chip-dot chip-all"></span>
        <span class="chip-num">{{ $total }}</span>
        <span class="chip-lbl">Total</span>
    </div>
    <div class="summary-chip">
        <span class="chip-dot chip-available"></span>
        <span class="chip-num">{{ $available }}</span>
        <span class="chip-lbl">Available</span>
    </div>
    <div class="summary-chip">
        <span class="chip-dot chip-occupied"></span>
        <span class="chip-num">{{ $occupied }}</span>
        <span class="chip-lbl">Occupied</span>
    </div>
    <div class="summary-chip">
        <span class="chip-dot chip-maintenance"></span>
        <span class="chip-num">{{ $maintenance }}</span>
        <span class="chip-lbl">Maintenance</span>
    </div>
</div>

{{-- ── Room Cards Grid ─────────────────────────────────────────── --}}
@if($rooms->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">🏨</div>
        <h3>No rooms found</h3>
        <p>Try adjusting your filters or add a new room.</p>
        <a class="button button-primary" href="{{ route('rooms.create') }}">Add First Room</a>
    </div>
@else
    <div class="rooms-catalog-grid">
        @foreach($rooms as $room)
        <div class="room-catalog-card status-card-{{ $room->status }}">
            {{-- Room photo thumbnail --}}
            @php
                $thumbSrc = $room->image
                    ? asset('storage/' . $room->image)
                    : ($room->roomType->image ? asset('storage/' . $room->roomType->image) : null);
            @endphp
            @if($thumbSrc)
            <div class="rcc-thumb">
                <img src="{{ $thumbSrc }}" alt="Room {{ $room->room_number }}" loading="lazy">
            </div>
            @endif

            {{-- Card Header --}}
            <div class="rcc-header">
                <div class="rcc-room-icon">
                    @if($room->status === 'available')   🟢
                    @elseif($room->status === 'occupied') 🔴
                    @else                                 🔧
                    @endif
                </div>
                <div class="rcc-room-number">{{ $room->room_number }}</div>
                <span class="status-badge status-{{ $room->status }}">{{ ucfirst($room->status) }}</span>
            </div>

            {{-- Card Body --}}
            <div class="rcc-body">
                <div class="rcc-meta-row">
                    <div class="rcc-meta-item">
                        <span class="rcc-meta-label">Type</span>
                        <span class="rcc-meta-value">{{ $room->roomType->name ?? '—' }}</span>
                    </div>
                    <div class="rcc-meta-item">
                        <span class="rcc-meta-label">Floor</span>
                        <span class="rcc-meta-value">{{ $room->floor }}</span>
                    </div>
                    <div class="rcc-meta-item">
                        <span class="rcc-meta-label">Rate/Night</span>
                        <span class="rcc-meta-value gold-text mono">
                            ₱ {{ number_format($room->roomType->base_price ?? 0, 2) }}
                        </span>
                    </div>
                </div>

                @if($room->roomType?->max_occupancy)
                <div class="rcc-occupancy">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Max {{ $room->roomType->max_occupancy }} {{ $room->roomType->max_occupancy == 1 ? 'guest' : 'guests' }}
                </div>
                @endif

                @if($room->roomType?->description)
                <p class="rcc-desc">{{ Str::limit($room->roomType->description, 80) }}</p>
                @endif
            </div>

            {{-- Card Actions --}}
            <div class="rcc-actions">
                <a href="{{ route('rooms.show', $room) }}" class="rcc-btn-view">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    View
                </a>
                <a href="{{ route('rooms.edit', $room) }}" class="rcc-btn-edit">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                </a>
                <form action="{{ route('rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Delete Room {{ $room->room_number }}? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rcc-btn-delete">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
@endif

{{-- ── Page-local Styles ───────────────────────────────────────── --}}
<style>
    /* Filter bar */
    .filter-bar {
        display: flex;
        align-items: flex-end;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding: 20px 24px;
        background: var(--surface);
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-md);
    }
    .filter-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 200px;
    }
    .filter-label {
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        color: var(--text-faint);
        font-weight: 600;
    }
    .filter-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 2px;
    }
    .btn-filter {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 11px 20px;
        background: var(--gold);
        color: var(--navy);
        border: none;
        border-radius: var(--radius-sm);
        font-family: 'Inter', sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        cursor: pointer;
        box-shadow: 0 3px 14px rgba(201,168,76,0.28);
        transition: all 0.2s ease;
    }
    .btn-filter:hover { background: var(--gold-light); box-shadow: 0 5px 20px rgba(201,168,76,0.40); transform: translateY(-1px); }
    .btn-clear {
        font-size: 0.78rem;
        color: var(--text-muted);
        padding: 8px 12px;
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-sm);
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-clear:hover { color: var(--text-primary); background: var(--surface-hover); }

    /* Summary chips */
    .rooms-summary {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
    .summary-chip {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: var(--surface);
        border: 1px solid var(--border-soft);
        border-radius: 100px;
    }
    .chip-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .chip-all         { background: var(--text-muted); }
    .chip-available   { background: #6FCF97; }
    .chip-occupied    { background: var(--gold); }
    .chip-maintenance { background: #F07070; }
    .chip-num { font-family: 'Playfair Display', serif; font-size: 1.0rem; color: var(--text-primary); font-weight: 600; }
    .chip-lbl { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.12em; color: var(--text-muted); font-weight: 500; }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 80px 24px;
        border: 1px dashed var(--border-soft);
        border-radius: var(--radius-md);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 14px;
    }
    .empty-icon { font-size: 3rem; opacity: 0.4; }
    .empty-state h3 { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--text-primary); }
    .empty-state p  { color: var(--text-muted); font-size: 0.92rem; }

    /* Catalog grid */
    .rooms-catalog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    /* Room catalog card */
    .room-catalog-card {
        background: var(--surface);
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-md);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all 0.25s ease;
        position: relative;
    }
    .room-catalog-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.35);
        border-color: var(--border);
    }

    /* Room photo thumbnail */
    .rcc-thumb {
        width: 100%; height: 160px; overflow: hidden; flex-shrink: 0;
    }
    .rcc-thumb img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform .4s ease;
        display: block;
    }
    .room-catalog-card:hover .rcc-thumb img { transform: scale(1.04); }

    /* Status-specific left border accent */
    .status-card-available   { border-left: 3px solid #6FCF97; }
    .status-card-occupied    { border-left: 3px solid var(--gold); }
    .status-card-maintenance { border-left: 3px solid #F07070; }

    .rcc-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 20px 14px;
        border-bottom: 1px solid var(--border-soft);
        background: rgba(255,255,255,0.02);
    }
    .rcc-room-icon { font-size: 1.1rem; line-height: 1; }
    .rcc-room-number {
        font-family: 'Playfair Display', serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        flex: 1;
    }

    .rcc-body { padding: 16px 20px; flex: 1; display: flex; flex-direction: column; gap: 12px; }

    .rcc-meta-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
    .rcc-meta-item { display: flex; flex-direction: column; gap: 3px; }
    .rcc-meta-label {
        font-size: 0.62rem;
        text-transform: uppercase;
        letter-spacing: 0.14em;
        color: var(--text-faint);
        font-weight: 600;
    }
    .rcc-meta-value {
        font-size: 0.85rem;
        color: var(--text-primary);
        font-weight: 500;
    }
    .rcc-meta-value.gold-text { color: var(--gold); }
    .rcc-meta-value.mono { font-family: 'JetBrains Mono', monospace; font-size: 0.80rem; }

    .rcc-occupancy {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.78rem;
        color: var(--text-muted);
    }
    .rcc-occupancy svg { opacity: 0.6; }

    .rcc-desc {
        font-size: 0.82rem;
        color: var(--text-faint);
        line-height: 1.6;
        margin: 0;
    }

    .rcc-actions {
        display: flex;
        align-items: center;
        gap: 0;
        border-top: 1px solid var(--border-soft);
        padding: 12px 16px;
        flex-wrap: wrap;
        gap: 8px;
    }
    .rcc-btn-view, .rcc-btn-edit, .rcc-btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.74rem;
        font-weight: 500;
        letter-spacing: 0.06em;
        padding: 6px 12px;
        border-radius: var(--radius-sm);
        border: 1px solid transparent;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .rcc-btn-view {
        color: var(--text-muted);
        border-color: var(--border-soft);
        background: transparent;
    }
    .rcc-btn-view:hover { color: var(--gold-light); border-color: rgba(201,168,76,0.3); background: var(--gold-dim); }
    .rcc-btn-edit {
        color: var(--text-muted);
        border-color: var(--border-soft);
        background: transparent;
    }
    .rcc-btn-edit:hover { color: var(--text-primary); background: var(--surface-hover); border-color: var(--border); }
    .rcc-btn-delete {
        color: rgba(240,112,112,0.7);
        background: transparent;
        border-color: transparent;
        margin-left: auto;
    }
    .rcc-btn-delete:hover { color: #F07070; background: rgba(192,57,43,0.10); border-color: rgba(240,112,112,0.3); }

    @media (max-width: 600px) {
        .rooms-catalog-grid { grid-template-columns: 1fr; }
        .filter-bar { flex-direction: column; }
        .filter-field { min-width: 100%; }
    }
</style>

@endsection
