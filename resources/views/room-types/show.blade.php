@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <p class="eyebrow">Inventory</p>
        <h1>{{ $roomType->name }}</h1>
    </div>
    <div class="rts-actions">
        <a class="button button-outline-gold" href="{{ route('room-types.edit', $roomType) }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit
        </a>
        <a class="button button-ghost" href="{{ route('room-types.index') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            All Room Types
        </a>
    </div>
</div>

@if($roomType->image)
<div class="rts-cover">
    <img src="{{ asset('storage/' . $roomType->image) }}" alt="{{ $roomType->name }}">
    <div class="rts-cover-overlay"></div>
</div>
@endif

{{-- ── Detail Grid ── --}}
<div class="rts-grid">
    <div class="rts-card">
        <div class="rts-card-header">
            <div class="rts-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            </div>
            <h3 class="rts-card-title">Details</h3>
        </div>
        <div class="rts-card-body">
            <div class="rts-detail-row">
                <span class="rts-detail-label">Name</span>
                <span class="rts-detail-value">{{ $roomType->name }}</span>
            </div>
            @if($roomType->description)
            <div class="rts-detail-row">
                <span class="rts-detail-label">Description</span>
                <span class="rts-detail-value">{{ $roomType->description }}</span>
            </div>
            @endif
            <div class="rts-detail-row">
                <span class="rts-detail-label">Max Occupancy</span>
                <span class="rts-detail-value gold-text">{{ $roomType->max_occupancy }} guests</span>
            </div>
        </div>
    </div>

    <div class="rts-card">
        <div class="rts-card-header">
            <div class="rts-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <h3 class="rts-card-title">Pricing</h3>
        </div>
        <div class="rts-card-body">
            <div class="rts-detail-row">
                <span class="rts-detail-label">Base Rate</span>
                <span class="rts-detail-value rts-price-val mono">₱{{ number_format($roomType->base_price, 2) }}</span>
            </div>
            <div class="rts-detail-row">
                <span class="rts-detail-label">Per Night</span>
                <span class="rts-detail-value" style="color:var(--text-faint);font-size:.82rem">Fixed rate</span>
            </div>
        </div>
    </div>

    <div class="rts-card">
        <div class="rts-card-header">
            <div class="rts-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            </div>
            <h3 class="rts-card-title">Rooms ({{ $roomType->rooms->count() }})</h3>
        </div>
        <div class="rts-card-body">
            @if($roomType->rooms->isEmpty())
                <p style="color:var(--text-faint);font-size:.85rem;padding:8px 0">No rooms of this type yet.</p>
            @else
                <div class="rts-room-chips">
                    @foreach($roomType->rooms as $room)
                        <a href="{{ route('rooms.show', $room) }}" class="rts-room-chip status-badge status-{{ $room->status }}">
                            {{ $room->room_number }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.rts-actions{display:flex;flex-wrap:wrap;gap:10px}

.rts-cover{
    position:relative;width:100%;height:240px;border-radius:var(--radius-md);
    overflow:hidden;margin-bottom:24px;
}
.rts-cover img{width:100%;height:100%;object-fit:cover;display:block}
.rts-cover-overlay{
    position:absolute;inset:0;
    background:linear-gradient(to bottom,transparent 40%,rgba(8,15,26,.7) 100%);
}

.rts-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px}

.rts-card{
    background:var(--surface);border:1px solid var(--border-soft);
    border-radius:var(--radius-md);overflow:hidden;transition:border-color .25s ease;
}
.rts-card:hover{border-color:var(--border)}

.rts-card-header{
    display:flex;align-items:center;gap:12px;
    padding:18px 22px;border-bottom:1px solid var(--border-soft);background:rgba(255,255,255,.015);
}
.rts-card-icon{
    width:36px;height:36px;border-radius:8px;background:var(--gold-dim);
    border:1px solid var(--border);display:flex;align-items:center;justify-content:center;
    color:var(--gold);flex-shrink:0;
}
.rts-card-title{font-family:'Playfair Display',serif;font-size:1.05rem;color:var(--text-primary)}

.rts-card-body{padding:20px 22px}

.rts-detail-row{
    display:flex;align-items:center;justify-content:space-between;
    padding:10px 0;border-bottom:1px solid var(--border-soft);
}
.rts-detail-row:last-child{border-bottom:none}
.rts-detail-label{font-size:.78rem;color:var(--text-muted);font-weight:500}
.rts-detail-value{font-size:.90rem;color:var(--text-primary);font-weight:500;text-align:right;max-width:60%}
.rts-price-val{font-family:'Playfair Display',serif !important;font-size:1.3rem !important;color:var(--gold) !important;font-weight:700 !important}

.rts-room-chips{display:flex;flex-wrap:wrap;gap:8px;padding:4px 0}
.rts-room-chip{
    text-decoration:none;font-size:.78rem;padding:4px 12px;border-radius:100px;
    transition:all .2s ease;font-weight:500;
}
.rts-room-chip:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(0,0,0,.2)}

@media(max-width:700px){
    .rts-actions{flex-direction:column;align-items:stretch}
    .rts-grid{grid-template-columns:1fr}
}
</style>
@endsection