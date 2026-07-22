@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <p class="eyebrow">Guests</p>
        <h1>{{ $guest->full_name }}</h1>
    </div>
    <div class="gs-actions">
        <a class="button button-outline-gold" href="{{ route('guests.edit', $guest) }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit
        </a>
        <a class="button button-ghost" href="{{ route('guests.index') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            All Guests
        </a>
    </div>
</div>

{{-- ── Guest Profile ── --}}
<div class="gs-profile">
    <div class="gs-avatar">
        {{ strtoupper(substr($guest->full_name ?? '?', 0, 1)) }}
    </div>
    <div class="gs-profile-info">
        <h2 class="gs-name">{{ $guest->full_name }}</h2>
        <div class="gs-contact">
            <span class="gs-contact-item">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                {{ $guest->email }}
            </span>
            @if($guest->phone)
            <span class="gs-contact-item">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span class="mono">{{ $guest->phone }}</span>
            </span>
            @endif
        </div>
    </div>
</div>

{{-- ── Booking History ── --}}
<div class="gs-section-header">
    <h2 class="gs-section-title">Booking History</h2>
    @if($guest->bookings->count())
        <span class="gs-booking-count">{{ $guest->bookings->count() }} booking{{ $guest->bookings->count() > 1 ? 's' : '' }}</span>
    @endif
</div>

@if($guest->bookings->isEmpty())
    <div class="gs-empty">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:.3"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <p>No bookings yet for this guest.</p>
    </div>
@else
    <div class="gs-bookings">
        @foreach($guest->bookings as $booking)
        <a href="{{ route('bookings.show', $booking) }}" class="gs-booking-card">
            <div class="gs-booking-left">
                <div class="gs-booking-room-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                </div>
                <div>
                    <div class="gs-booking-room-num">Room {{ $booking->room->room_number ?? '—' }}</div>
                    <div class="gs-booking-type">{{ $booking->room->roomType->name ?? '—' }}</div>
                </div>
            </div>
            <div class="gs-booking-dates">
                <span class="mono">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d') }}</span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                <span class="mono">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d') }}</span>
            </div>
            <span class="status-badge status-{{ $booking->status }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span>
            <span class="gs-booking-arrow">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </span>
        </a>
        @endforeach
    </div>
@endif

<style>
.gs-actions{display:flex;flex-wrap:wrap;gap:10px}

/* Profile */
.gs-profile{
    display:flex;align-items:center;gap:20px;
    padding:28px 30px;margin-bottom:32px;
    background:var(--surface);border:1px solid var(--border-soft);
    border-radius:var(--radius-md);
}
.gs-avatar{
    width:64px;height:64px;border-radius:50%;
    background:linear-gradient(135deg,var(--gold-dim),rgba(201,168,76,.22));
    border:2px solid var(--border);
    display:flex;align-items:center;justify-content:center;
    font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:var(--gold);
    flex-shrink:0;
}
.gs-profile-info{display:flex;flex-direction:column;gap:6px}
.gs-name{font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--text-primary);margin:0}
.gs-contact{display:flex;flex-wrap:wrap;gap:16px}
.gs-contact-item{display:flex;align-items:center;gap:6px;font-size:.85rem;color:var(--text-muted)}
.gs-contact-item svg{opacity:.5;flex-shrink:0}

/* Section header */
.gs-section-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.gs-section-title{font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--text-primary)}
.gs-booking-count{font-size:.78rem;color:var(--text-muted);background:var(--surface);border:1px solid var(--border-soft);border-radius:100px;padding:4px 12px}

/* Empty */
.gs-empty{
    text-align:center;padding:48px 24px;
    border:1px dashed var(--border-soft);border-radius:var(--radius-md);
    display:flex;flex-direction:column;align-items:center;gap:12px;
}
.gs-empty p{color:var(--text-muted);font-size:.9rem}

/* Bookings list */
.gs-bookings{
    display:flex;flex-direction:column;gap:8px;
}
.gs-booking-card{
    display:flex;align-items:center;gap:20px;
    padding:16px 22px;background:var(--surface);
    border:1px solid var(--border-soft);border-radius:var(--radius-md);
    text-decoration:none;transition:all .25s ease;
}
.gs-booking-card:hover{
    border-color:var(--border);background:var(--surface-hover);
    transform:translateX(4px);
}

.gs-booking-left{display:flex;align-items:center;gap:10px;flex:1;min-width:0}
.gs-booking-room-icon{
    width:32px;height:32px;background:var(--gold-dim);border:1px solid var(--border);
    border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--gold);flex-shrink:0;
}
.gs-booking-room-num{font-size:.88rem;font-weight:600;color:var(--text-primary)}
.gs-booking-type{font-size:.72rem;color:var(--text-muted)}

.gs-booking-dates{display:flex;align-items:center;gap:6px;font-size:.82rem;color:var(--text-muted);flex-shrink:0}

.gs-booking-arrow{color:var(--text-faint);flex-shrink:0;transition:color .2s}
.gs-booking-card:hover .gs-booking-arrow{color:var(--gold)}

@media(max-width:700px){
    .gs-actions{flex-direction:column;align-items:stretch}
    .gs-profile{flex-direction:column;text-align:center}
    .gs-contact{justify-content:center}
    .gs-booking-card{flex-wrap:wrap;gap:12px}
    .gs-booking-dates{display:none}
}
</style>
@endsection