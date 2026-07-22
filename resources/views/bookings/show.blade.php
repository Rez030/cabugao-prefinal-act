@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <p class="eyebrow">Reservations</p>
        <h1>Booking #{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</h1>
    </div>
    <div class="bs-actions">
        <a class="button button-outline-gold" href="{{ route('bookings.receipt', $booking) }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Receipt
        </a>
        <a class="button button-primary" href="{{ route('bookings.receipt.pdf', $booking) }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Download PDF
        </a>
        @if(auth()->user()->isAdmin())
            @if($booking->status === 'confirmed')
                <form method="POST" action="{{ route('admin.bookings.check-in', $booking) }}" onsubmit="return confirm('Check in this guest now?')">
                    @csrf
                    <button type="submit" class="button button-ghost" style="color:#059669;border-color:#059669">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>
                        Check In
                    </button>
                </form>
            @endif
            <a class="button button-ghost" href="{{ route('bookings.edit', $booking) }}">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit
            </a>
        @endif
        @if(!auth()->user()->isAdmin() && in_array($booking->status, ['reserved', 'pending', 'confirmed']))
            <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Are you sure you want to cancel this booking? This cannot be undone.')">
                @csrf
                <button type="submit" class="button button-ghost" style="color:#DC2626;border-color:#DC2626">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    Cancel Booking
                </button>
            </form>
        @endif
        <a class="button button-ghost" href="{{ auth()->user()->isAdmin() ? route('bookings.index') : route('bookings.my') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            {{ auth()->user()->isAdmin() ? 'All Bookings' : 'My Bookings' }}
        </a>
    </div>
</div>

{{-- ── Status Banner ── --}}
@php
    $statusColors = [
        'pending'    => ['bg' => 'rgba(137,180,248,.10)', 'border' => 'rgba(137,180,248,.35)', 'text' => '#89B4F8'],
        'confirmed'  => ['bg' => 'rgba(111,207,151,.10)', 'border' => 'rgba(111,207,151,.35)', 'text' => '#6FCF97'],
        'checked_in' => ['bg' => 'rgba(201,168,76,.10)',  'border' => 'rgba(201,168,76,.35)',  'text' => 'var(--gold)'],
        'checked_out'=> ['bg' => 'rgba(255,255,255,.05)','border' => 'rgba(255,255,255,.15)', 'text' => 'var(--text-muted)'],
        'cancelled'  => ['bg' => 'rgba(240,112,112,.10)', 'border' => 'rgba(240,112,112,.35)', 'text' => '#F07070'],
    ];
    $sc = $statusColors[$booking->status] ?? $statusColors['pending'];
@endphp
<div class="bs-status-banner" style="background:{{ $sc['bg'] }};border-color:{{ $sc['border'] }};color:{{ $sc['text'] }}">
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        <span class="status-badge status-{{ $booking->status }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span>
        <span class="bk-type-badge {{ $booking->type === 'walk_in' ? 'bk-type-walkin' : 'bk-type-reserve' }}">{{ $booking->type === 'walk_in' ? 'Walk-in' : 'Reserve' }}</span>
    </div>
    <span class="bs-status-date">Booked on {{ $booking->created_at->format('M d, Y \a\t h:i A') }}</span>
</div>

{{-- ── Detail Cards ── --}}
<div class="bs-grid">
    {{-- Room Info --}}
    <div class="bs-card">
        <div class="bs-card-header">
            <div class="bs-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            </div>
            <h3 class="bs-card-title">Room</h3>
        </div>
        <div class="bs-card-body">
            <div class="bs-detail-row">
                <span class="bs-detail-label">Room Number</span>
                <span class="bs-detail-value mono">{{ $booking->room->room_number ?? '—' }}</span>
            </div>
            <div class="bs-detail-row">
                <span class="bs-detail-label">Room Type</span>
                <span class="bs-detail-value">{{ $booking->room->roomType->name ?? '—' }}</span>
            </div>
            <div class="bs-detail-row">
                <span class="bs-detail-label">Floor</span>
                <span class="bs-detail-value">{{ $booking->room->floor ?? '—' }}</span>
            </div>
            @if($booking->room->roomType?->max_occupancy)
            <div class="bs-detail-row">
                <span class="bs-detail-label">Max Occupancy</span>
                <span class="bs-detail-value gold-text">{{ $booking->room->roomType->max_occupancy }} guests</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Dates & Guests --}}
    <div class="bs-card">
        <div class="bs-card-header">
            <div class="bs-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <h3 class="bs-card-title">Stay Details</h3>
        </div>
        <div class="bs-card-body">
            <div class="bs-detail-row">
                <span class="bs-detail-label">Check In</span>
                <span class="bs-detail-value mono">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }}</span>
            </div>
            <div class="bs-detail-row">
                <span class="bs-detail-label">Check Out</span>
                <span class="bs-detail-value mono">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</span>
            </div>
            <div class="bs-detail-row">
                <span class="bs-detail-label">Nights</span>
                <span class="bs-detail-value mono">
                    @php
                        $nights = max(1, \Carbon\Carbon::parse($booking->check_in_date)->diffInDays(\Carbon\Carbon::parse($booking->check_out_date)));
                    @endphp
                    {{ $nights }} {{ $nights == 1 ? 'night' : 'nights' }}
                </span>
            </div>
            <div class="bs-detail-row">
                <span class="bs-detail-label">Guests</span>
                <span class="bs-detail-value">{{ $booking->guest_count }} {{ $booking->guest_count == 1 ? 'guest' : 'guests' }}</span>
            </div>
        </div>
    </div>

    {{-- Pricing --}}
    <div class="bs-card">
        <div class="bs-card-header">
            <div class="bs-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <h3 class="bs-card-title">Pricing</h3>
        </div>
        <div class="bs-card-body">
            @php
                $ratePerNight = $booking->room->roomType->base_price ?? 0;
            @endphp
            <div class="bs-detail-row">
                <span class="bs-detail-label">Rate / Night</span>
                <span class="bs-detail-value mono">₱{{ number_format($ratePerNight, 2) }}</span>
            </div>
            <div class="bs-detail-row">
                <span class="bs-detail-label">Nights</span>
                <span class="bs-detail-value mono">× {{ $nights }}</span>
            </div>
            <div class="bs-detail-row bs-detail-row--total">
                <span class="bs-detail-label">Total</span>
                <span class="bs-detail-value bs-total-val mono">₱{{ number_format($booking->total_price, 2) }}</span>
            </div>
        </div>
    </div>

    {{-- Payment Info --}}
    <div class="bs-card">
        <div class="bs-card-header">
            <div class="bs-card-icon" style="background:rgba(5,150,105,.08);color:#059669;border-color:rgba(5,150,105,.2)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </div>
            <h3 class="bs-card-title">Payment</h3>
        </div>
        <div class="bs-card-body">
            <div class="bs-detail-row">
                <span class="bs-detail-label">Method</span>
                <span class="bs-detail-value">{{ $booking->payment_method_label }}</span>
            </div>
            <div class="bs-detail-row">
                <span class="bs-detail-label">Payment Status</span>
                <span class="bk-pay-badge {{ $booking->payment_status_badge }}">{{ ucfirst($booking->payment_status) }}</span>
            </div>
            <div class="bs-detail-row">
                <span class="bs-detail-label">Amount Paid</span>
                <span class="bs-detail-value mono gold-text">₱{{ number_format($booking->amount_paid, 2) }}</span>
            </div>
            @if($booking->payment_date)
            <div class="bs-detail-row">
                <span class="bs-detail-label">Payment Date</span>
                <span class="bs-detail-value mono">{{ $booking->payment_date->format('M d, Y h:i A') }}</span>
            </div>
            @endif
            @if($booking->transaction_id)
            <div class="bs-detail-row">
                <span class="bs-detail-label">Transaction ID</span>
                <span class="bs-detail-value mono">{{ $booking->transaction_id }}</span>
            </div>
            @endif
            <div class="bs-detail-row">
                <span class="bs-detail-label">Balance</span>
                <span class="bs-detail-value mono" style="color:{{ ($booking->total_price - $booking->amount_paid) > 0 ? 'var(--danger)' : 'var(--success)' }}">
                    ₱{{ number_format($booking->total_price - $booking->amount_paid, 2) }}
                </span>
            </div>
            @if($booking->payment_notes)
            <div class="bs-detail-row" style="border-bottom:none">
                <span class="bs-detail-label">Notes</span>
                <span class="bs-detail-value" style="font-size:.82rem;color:var(--text-muted);text-align:right;max-width:60%">{{ $booking->payment_notes }}</span>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
/* ── Actions ── */
.bs-actions{display:flex;flex-wrap:wrap;gap:10px;align-items:center}

/* ── Status Banner ── */
.bs-status-banner{
    display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;
    padding:16px 22px;border:1px solid;border-radius:var(--radius-md);margin-bottom:28px;
}
.bs-status-date{font-size:.80rem;opacity:.8}

/* ── Type Badge ── */
.bk-type-badge {
    display: inline-block;
    font-size: .62rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    padding: 3px 10px;
    border-radius: var(--radius-full);
    vertical-align: middle;
}
.bk-type-reserve {
    background: rgba(184,154,46,.12);
    color: #92400E;
    border: 1px solid rgba(184,154,46,.25);
}
.bk-type-walkin {
    background: rgba(5,150,105,.08);
    color: #065F46;
    border: 1px solid rgba(5,150,105,.2);
}

/* ── Grid ── */
.bs-grid{
    display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px;
}

/* ── Detail Card ── */
.bs-card{
    background:var(--surface);border:1px solid var(--border-soft);
    border-radius:var(--radius-md);overflow:hidden;
    transition:border-color .25s ease;
}
.bs-card:hover{border-color:var(--border)}

.bs-card-header{
    display:flex;align-items:center;gap:12px;
    padding:18px 22px;border-bottom:1px solid var(--border-soft);
    background:rgba(255,255,255,.015);
}
.bs-card-icon{
    width:36px;height:36px;border-radius:8px;
    background:var(--gold-dim);border:1px solid var(--border);
    display:flex;align-items:center;justify-content:center;color:var(--gold);flex-shrink:0;
}
.bs-card-title{font-family:'Playfair Display',serif;font-size:1.05rem;color:var(--text-primary)}

.bs-card-body{padding:20px 22px}

/* Detail rows */
.bs-detail-row{
    display:flex;align-items:center;justify-content:space-between;
    padding:10px 0;border-bottom:1px solid var(--border-soft);
}
.bs-detail-row:last-child{border-bottom:none}
.bs-detail-row--total{border-top:1px solid var(--border);margin-top:4px;padding-top:14px}
.bs-detail-label{font-size:.78rem;color:var(--text-muted);font-weight:500}
.bs-detail-value{font-size:.90rem;color:var(--text-primary);font-weight:500}
.bs-total-val{font-family:'Playfair Display',serif !important;font-size:1.3rem !important;color:var(--gold) !important;font-weight:700 !important}

@media(max-width:700px){
    .bs-actions{flex-direction:column;align-items:stretch}
    .bs-grid{grid-template-columns:1fr}
    .bs-status-banner{flex-direction:column;align-items:flex-start}
}
</style>
@endsection