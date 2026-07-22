@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <p class="eyebrow">Reservations</p>
        <h1>Bookings</h1>
    </div>
    <a class="button button-primary" href="{{ route('bookings.create') }}">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        New Booking
    </a>
</div>

{{-- ── Filter Bar ──────────────────────────────────────────────── --}}
<form class="bk-filter-bar" method="GET" action="{{ route('bookings.index') }}">
    <div class="bk-filter-field">
        <span class="bk-filter-label">Status</span>
        <div class="bk-select-wrap">
            <select name="status">
                <option value="">All Statuses</option>
                <option value="pending"    {{ request('status') === 'pending'    ? 'selected' : '' }}>Pending</option>
                <option value="confirmed"  {{ request('status') === 'confirmed'  ? 'selected' : '' }}>Confirmed</option>
                <option value="checked_in"  {{ request('status') === 'checked_in'  ? 'selected' : '' }}>Checked In</option>
                <option value="checked_out" {{ request('status') === 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                <option value="cancelled"  {{ request('status') === 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
            </select>
            <span class="bk-select-chevron">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
        </div>
    </div>
    <div class="bk-filter-field">
        <span class="bk-filter-label">Payment</span>
        <div class="bk-select-wrap">
            <select name="payment_status">
                <option value="">All Payments</option>
                <option value="unpaid"  {{ request('payment_status') === 'unpaid'  ? 'selected' : '' }}>Unpaid</option>
                <option value="partial" {{ request('payment_status') === 'partial' ? 'selected' : '' }}>Partial</option>
                <option value="paid"    {{ request('payment_status') === 'paid'    ? 'selected' : '' }}>Paid</option>
            </select>
            <span class="bk-select-chevron">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
        </div>
    </div>
    <div class="bk-filter-actions">
        <button class="bk-btn-filter" type="submit">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
            Filter
        </button>
        @if(request('status') || request('payment_status'))
            <a href="{{ route('bookings.index') }}" class="bk-btn-clear">Clear</a>
        @endif
    </div>
</form>

{{-- ── Summary Chips ───────────────────────────────────────────── --}}
@php
    $total     = $bookings->count();
    $pending   = $bookings->where('status','pending')->count();
    $confirmed = $bookings->where('status','confirmed')->count();
    $checkedIn = $bookings->where('status','checked_in')->count();
    $checkedOut= $bookings->where('status','checked_out')->count();
    $cancelled = $bookings->where('status','cancelled')->count();
@endphp
<div class="bk-summary">
    <div class="bk-chip">
        <span class="bk-chip-dot" style="background:var(--text-muted)"></span>
        <span class="bk-chip-num">{{ $total }}</span>
        <span class="bk-chip-lbl">All</span>
    </div>
    @if($pending)
    <div class="bk-chip">
        <span class="bk-chip-dot" style="background:#89B4F8"></span>
        <span class="bk-chip-num">{{ $pending }}</span>
        <span class="bk-chip-lbl">Pending</span>
    </div>
    @endif
    @if($confirmed)
    <div class="bk-chip">
        <span class="bk-chip-dot" style="background:#6FCF97"></span>
        <span class="bk-chip-num">{{ $confirmed }}</span>
        <span class="bk-chip-lbl">Confirmed</span>
    </div>
    @endif
    @if($checkedIn)
    <div class="bk-chip">
        <span class="bk-chip-dot" style="background:var(--gold)"></span>
        <span class="bk-chip-num">{{ $checkedIn }}</span>
        <span class="bk-chip-lbl">In House</span>
    </div>
    @endif
    @if($checkedOut)
    <div class="bk-chip">
        <span class="bk-chip-dot" style="background:rgba(255,255,255,.25)"></span>
        <span class="bk-chip-num">{{ $checkedOut }}</span>
        <span class="bk-chip-lbl">Checked Out</span>
    </div>
    @endif
    @if($cancelled)
    <div class="bk-chip">
        <span class="bk-chip-dot" style="background:#F07070"></span>
        <span class="bk-chip-num">{{ $cancelled }}</span>
        <span class="bk-chip-lbl">Cancelled</span>
    </div>
    @endif
</div>

{{-- ── Bookings Grid ───────────────────────────────────────────── --}}
@if($bookings->isEmpty())
    <div class="bk-empty">
        <div class="bk-empty-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:.35"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <h3>No bookings found</h3>
        <p>Try adjusting your filter or create a new booking.</p>
        <a class="button button-primary" href="{{ route('bookings.create') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Create Booking
        </a>
    </div>
@else
    <div class="bk-grid">
        @foreach($bookings as $booking)
        <div class="bk-card bk-card--{{ $booking->status }}">
            <div class="bk-card-top">
                <div class="bk-card-room">
                    <div class="bk-card-room-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    </div>
                    <div>
                        <div class="bk-card-room-num">Room {{ $booking->room->room_number ?? '—' }}</div>
                        <div class="bk-card-room-type">{{ $booking->room->roomType->name ?? '—' }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:6px">
                    <span class="status-badge status-{{ $booking->status }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span>
                    <span class="bk-type-badge {{ $booking->type === 'walk_in' ? 'bk-type-walkin' : 'bk-type-reserve' }}">{{ $booking->type === 'walk_in' ? 'Walk-in' : 'Reserve' }}</span>
                </div>
            </div>

            <div class="bk-card-dates">
                <div class="bk-card-date-block">
                    <span class="bk-card-date-label">Check In</span>
                    <span class="bk-card-date-val mono">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }}</span>
                </div>
                <div class="bk-card-date-arrow">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </div>
                <div class="bk-card-date-block">
                    <span class="bk-card-date-label">Check Out</span>
                    <span class="bk-card-date-val mono">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</span>
                </div>
            </div>

            <div class="bk-card-meta">
                <span class="bk-card-meta-item">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    {{ $booking->guest_count }} {{ $booking->guest_count == 1 ? 'guest' : 'guests' }}
                </span>
                <span class="bk-card-meta-item bk-card-price mono">₱{{ number_format($booking->total_price, 0) }}</span>
            </div>
            @if($booking->payment_method)
            <div class="bk-card-payment">
                <span class="bk-pay-badge bk-pay-{{ $booking->payment_status }}">
                    <i class="fa-solid fa-{{ match($booking->payment_status) { 'paid' => 'circle-check', 'partial' => 'clock', default => 'minus-circle' } }} fa-xs"></i>
                    {{ ucfirst($booking->payment_status) }}
                </span>
                <span class="bk-pay-method">{{ $booking->payment_method_label }}</span>
            </div>
            @endif

            <div class="bk-card-actions">
                <a href="{{ route('bookings.show', $booking) }}" class="bk-action-btn">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    View
                </a>
                <a href="{{ route('bookings.receipt', $booking) }}" class="bk-action-btn">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    Receipt
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('bookings.edit', $booking) }}" class="bk-action-btn">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                    </a>
                    @if($booking->status !== 'checked_out' && $booking->status !== 'cancelled')
                        <form action="{{ route('admin.bookings.check-out', $booking) }}" method="POST" style="display:inline-flex">
                            @csrf
                            <button type="submit" class="bk-action-btn bk-action-btn--gold">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 10 4 15 9 20"/><path d="M20 4v7a4 4 0 0 1-4 4H4"/></svg>
                                Check Out
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Delete this booking?')" style="display:inline-flex;margin-left:auto">
                        @csrf @method('DELETE')
                        <button type="submit" class="bk-action-btn bk-action-btn--danger">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
@endif

<style>
/* ── Filter Bar ── */
.bk-filter-bar{
    display:flex;align-items:flex-end;gap:18px;flex-wrap:wrap;
    margin-bottom:20px;padding:20px 24px;
    background:var(--surface);border:1px solid var(--border-soft);border-radius:var(--radius-md);
}
.bk-filter-field{display:flex;flex-direction:column;gap:6px;min-width:200px}
.bk-filter-label{font-size:.68rem;text-transform:uppercase;letter-spacing:.16em;color:var(--text-faint);font-weight:600}
.bk-filter-actions{display:flex;align-items:center;gap:10px;padding-bottom:2px}
.bk-select-wrap{position:relative}
.bk-select-wrap select{padding-right:40px}
.bk-select-chevron{
    position:absolute;right:12px;top:50%;transform:translateY(-50%);
    pointer-events:none;color:var(--gold);opacity:.7;
}
.bk-btn-filter{
    display:inline-flex;align-items:center;gap:6px;padding:11px 20px;
    background:var(--gold);color:var(--navy);border:none;border-radius:var(--radius-sm);
    font-family:'Inter',sans-serif;font-size:.78rem;font-weight:700;
    letter-spacing:.12em;text-transform:uppercase;cursor:pointer;
    box-shadow:0 3px 14px rgba(201,168,76,.28);transition:all .2s ease;
}
.bk-btn-filter:hover{background:var(--gold-light);box-shadow:0 5px 20px rgba(201,168,76,.40);transform:translateY(-1px)}
.bk-btn-clear{font-size:.78rem;color:var(--text-muted);padding:8px 12px;border:1px solid var(--border-soft);border-radius:var(--radius-sm);text-decoration:none;transition:all .2s}
.bk-btn-clear:hover{color:var(--text-primary);background:var(--surface-hover)}

/* ── Summary Chips ── */
.bk-summary{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:24px}
.bk-chip{
    display:flex;align-items:center;gap:8px;padding:8px 16px;
    background:var(--surface);border:1px solid var(--border-soft);border-radius:100px;
}
.bk-chip-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
.bk-chip-num{font-family:'Playfair Display',serif;font-size:1.0rem;color:var(--text-primary);font-weight:600}
.bk-chip-lbl{font-size:.72rem;text-transform:uppercase;letter-spacing:.12em;color:var(--text-muted);font-weight:500}

/* ── Empty State ── */
.bk-empty{
    text-align:center;padding:80px 24px;
    border:1px dashed var(--border-soft);border-radius:var(--radius-md);
    display:flex;flex-direction:column;align-items:center;gap:14px;
}
.bk-empty-icon{margin-bottom:8px}
.bk-empty h3{font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--text-primary)}
.bk-empty p{color:var(--text-muted);font-size:.92rem}

/* ── Cards Grid ── */
.bk-grid{
    display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:18px;
}

/* ── Booking Card ── */
.bk-card{
    background:var(--surface);border:1px solid var(--border-soft);
    border-radius:var(--radius-md);overflow:hidden;
    display:flex;flex-direction:column;
    transition:all .25s ease;position:relative;
}
.bk-card:hover{
    transform:translateY(-2px);box-shadow:0 12px 40px rgba(0,0,0,.35);border-color:var(--border);
}

/* Status accent line */
.bk-card--pending::after,.bk-card--confirmed::after,.bk-card--checked_in::after,.bk-card--checked_out::after,.bk-card--cancelled::after{
    content:'';position:absolute;top:0;left:0;right:0;height:3px;
}
.bk-card--pending::after{background:linear-gradient(90deg,#89B4F8,rgba(137,180,248,.3))}
.bk-card--confirmed::after{background:linear-gradient(90deg,#6FCF97,rgba(111,207,151,.3))}
.bk-card--checked_in::after{background:linear-gradient(90deg,var(--gold),rgba(201,168,76,.3))}
.bk-card--checked_out::after{background:linear-gradient(90deg,rgba(255,255,255,.2),rgba(255,255,255,.05))}
.bk-card--cancelled::after{background:linear-gradient(90deg,#F07070,rgba(240,112,112,.3))}

/* Card top */
.bk-card-top{
    display:flex;align-items:center;justify-content:space-between;
    padding:20px 22px 16px;border-bottom:1px solid var(--border-soft);
}
.bk-card-room{display:flex;align-items:center;gap:12px}
.bk-card-room-icon{
    width:38px;height:38px;background:var(--gold-dim);border:1px solid var(--border);
    border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--gold);flex-shrink:0;
}
.bk-card-room-num{font-size:.92rem;font-weight:600;color:var(--text-primary)}
.bk-card-room-type{font-size:.72rem;color:var(--text-muted);margin-top:1px}

/* Dates */
.bk-card-dates{
    display:flex;align-items:center;gap:16px;padding:18px 22px;
    background:rgba(255,255,255,.015);
}
.bk-card-date-block{display:flex;flex-direction:column;gap:3px}
.bk-card-date-label{font-size:.62rem;text-transform:uppercase;letter-spacing:.14em;color:var(--text-faint);font-weight:600}
.bk-card-date-val{font-size:.90rem;color:var(--text-primary);font-weight:500}
.bk-card-date-arrow{color:var(--text-faint);flex-shrink:0}

/* Meta row */
.bk-card-meta{
    display:flex;align-items:center;justify-content:space-between;
    padding:14px 22px;border-top:1px solid var(--border-soft);
}
.bk-card-meta-item{display:flex;align-items:center;gap:6px;font-size:.80rem;color:var(--text-muted)}
.bk-card-meta-item svg{opacity:.6}
.bk-card-price{font-size:.95rem;color:var(--gold);font-weight:600;font-family:'JetBrains Mono',monospace !important}

/* Actions */
.bk-card-actions{
    display:flex;align-items:center;gap:6px;padding:12px 16px;
    border-top:1px solid var(--border-soft);flex-wrap:wrap;
}
.bk-action-btn{
    display:inline-flex;align-items:center;gap:5px;font-size:.72rem;font-weight:500;
    padding:5px 10px;border-radius:var(--radius-sm);border:1px solid transparent;
    cursor:pointer;font-family:'Inter',sans-serif;text-decoration:none;
    color:var(--text-muted);background:transparent;transition:all .18s ease;
}
.bk-action-btn:hover{color:var(--gold-light);border-color:rgba(201,168,76,.25);background:var(--gold-dim)}
.bk-action-btn--gold{color:var(--gold-light);border-color:rgba(201,168,76,.25)}
.bk-action-btn--gold:hover{color:var(--gold);background:rgba(201,168,76,.18)}
.bk-action-btn--danger{color:rgba(240,112,112,.7);margin-left:auto}
.bk-action-btn--danger:hover{color:#F07070;background:rgba(192,57,43,.10);border-color:rgba(240,112,112,.3)}

/* Payment badge row */
.bk-card-payment{
    display:flex;align-items:center;justify-content:space-between;
    padding:10px 22px;border-top:1px solid var(--border-soft);
    background:var(--bg-primary);
}
.bk-pay-method{font-size:.78rem;color:var(--text-muted);font-weight:500}

/* Type badge */
.bk-type-badge {
    display: inline-block;
    font-size: .60rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    padding: 2px 8px;
    border-radius: var(--radius-full);
}
.bk-type-reserve {
    background: rgba(184,154,46,.1);
    color: #92400E;
    border: 1px solid rgba(184,154,46,.25);
}
.bk-type-walkin {
    background: rgba(5,150,105,.08);
    color: #065F46;
    border: 1px solid rgba(5,150,105,.2);
}

@media(max-width:600px){
    .bk-grid{grid-template-columns:1fr}
    .bk-filter-bar{flex-direction:column}
    .bk-filter-field{min-width:100%}
    .bk-card-dates{flex-direction:column;align-items:flex-start;gap:8px}
    .bk-card-date-arrow{transform:rotate(90deg)}
}
</style>
@endsection