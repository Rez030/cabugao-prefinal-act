@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <p class="eyebrow">Reservations</p>
        <h1>My Bookings</h1>
    </div>
    <div style="display:flex;gap:10px;align-items:center">
        <a class="button button-primary" href="{{ route('booking.wizard.welcome') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            New Booking
        </a>
    </div>
</div>

@if($bookings->isEmpty())
    <div class="bs-empty">
        <div class="bs-empty-icon">
            <i class="fa-solid fa-calendar-xmark"></i>
        </div>
        <h3>No Bookings Yet</h3>
        <p>You haven't made any reservations. Start by booking a room.</p>
        <a class="button button-primary" href="{{ route('booking.wizard.welcome') }}">Book a Room</a>
    </div>
@else
    {{-- Summary chips --}}
    <div class="bs-chips">
        <span class="bs-chip bs-chip--active">All <strong>{{ $bookings->count() }}</strong></span>
        <span class="bs-chip">Pending <strong>{{ $bookings->where('status','pending')->count() }}</strong></span>
        <span class="bs-chip">Reserved <strong>{{ $bookings->where('status','reserved')->count() }}</strong></span>
        <span class="bs-chip">Confirmed <strong>{{ $bookings->where('status','confirmed')->count() }}</strong></span>
        <span class="bs-chip">In House <strong>{{ $bookings->where('status','checked_in')->count() }}</strong></span>
        <span class="bs-chip">Cancelled <strong>{{ $bookings->where('status','cancelled')->count() }}</strong></span>
    </div>

    <div class="bs-list">
        @foreach($bookings as $booking)
        <div class="bs-card-mini">
            <div class="bs-cm-left">
                <div class="bs-cm-room">
                    <span class="bs-cm-rnum mono">{{ $booking->room->room_number ?? '—' }}</span>
                    <span class="bs-cm-type">{{ $booking->room->roomType->name ?? '—' }}</span>
                </div>
                <div class="bs-cm-dates">
                    <span class="mono">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d') }}</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    <span class="mono">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</span>
                </div>
            </div>
            <div class="bs-cm-right">
                <span class="status-badge status-{{ $booking->status }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span>
                <span class="bk-type-badge {{ $booking->type === 'walk_in' ? 'bk-type-walkin' : 'bk-type-reserve' }}">{{ $booking->type === 'walk_in' ? 'Walk-in' : 'Reserve' }}</span>
                <span class="bs-cm-price mono">₱{{ number_format($booking->total_price, 2) }}</span>
                <a class="button button-outline-gold button-sm" href="{{ route('bookings.show', $booking) }}">View</a>
            </div>
        </div>
        @endforeach
    </div>
@endif

<style>
.bs-empty {
    text-align: center;
    padding: 60px 20px;
    background: var(--surface);
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-lg);
}
.bs-empty-icon {
    width: 56px; height: 56px;
    border-radius: 50%;
    background: var(--bg-secondary);
    border: 1px solid var(--border-soft);
    display: inline-flex; align-items: center; justify-content: center;
    color: var(--text-muted);
    font-size: 1.3rem;
    margin-bottom: 16px;
}
.bs-empty h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: var(--text-primary);
    margin: 0 0 6px;
}
.bs-empty p {
    font-size: .85rem;
    color: var(--text-muted);
    margin: 0 0 20px;
}

.bs-chips {
    display: flex; gap: 8px; flex-wrap: wrap;
    margin-bottom: 20px;
}
.bs-chip {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 6px 14px;
    background: var(--surface);
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-full);
    font-size: .78rem;
    color: var(--text-muted);
}
.bs-chip strong {
    color: var(--text-primary);
    font-weight: 700;
}
.bs-chip--active {
    background: var(--gold-dim);
    border-color: rgba(184,154,46,.25);
    color: #92400E;
}
.bs-chip--active strong { color: #92400E; }

.bs-list {
    display: flex; flex-direction: column; gap: 10px;
}
.bs-card-mini {
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    padding: 16px 20px;
    background: var(--surface);
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-md);
    transition: border-color .2s;
}
.bs-card-mini:hover { border-color: var(--border); }
.bs-cm-left { display: flex; flex-direction: column; gap: 4px; }
.bs-cm-room { display: flex; align-items: center; gap: 8px; }
.bs-cm-rnum {
    font-size: 1rem; font-weight: 700;
    color: var(--text-primary);
}
.bs-cm-type {
    font-size: .72rem; color: var(--text-muted);
    padding: 2px 8px;
    background: var(--bg-secondary);
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-full);
}
.bs-cm-dates {
    display: flex; align-items: center; gap: 6px;
    font-size: .82rem; color: var(--text-muted);
}
.bs-cm-right {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
}
.bs-cm-price {
    font-size: .95rem; font-weight: 700; color: var(--gold);
}
.button-sm { padding: 6px 14px !important; font-size: .75rem !important; }

@media(max-width:700px) {
    .bs-card-mini { flex-direction: column; align-items: flex-start; }
    .bs-cm-right { width: 100%; justify-content: flex-end; }
}
</style>
@endsection
