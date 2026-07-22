@extends('layouts.app')

@section('content')
@php
    $checkIn     = \Carbon\Carbon::parse($booking->check_in_date);
    $checkOut    = \Carbon\Carbon::parse($booking->check_out_date);
    $nights      = max(1, $checkIn->diffInDays($checkOut));
    $ratePerNight = $booking->room->roomType->base_price ?? 0;
    $balance     = $booking->total_price - $booking->amount_paid;
@endphp

<div class="receipt-page">

    {{-- Top bar --}}
    <div class="receipt-topbar">
        <a class="rback" href="{{ route('bookings.show', $booking) }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><polyline points="12 19 5 12 12 5"/></svg>
            Back to Booking
        </a>
        <div class="receipt-topbar-actions">
            @if(auth()->user()->isAdmin())
                <a class="rlink" href="{{ route('bookings.edit', $booking) }}">Edit</a>
            @endif
            <a class="rbtn-pdf" href="{{ route('bookings.receipt.pdf', $booking) }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Download PDF
            </a>
        </div>
    </div>

    {{-- Receipt card --}}
    <div class="rcard">

        {{-- Header --}}
        <div class="rcard-head">
            <div class="rcard-brand">InnKeep</div>
            <p class="rcard-subtitle">Reservation Receipt</p>
        </div>

        {{-- Ref bar --}}
        <div class="r-refbar">
            <span class="r-refbar-label">Confirmation Code</span>
            <span class="r-refbar-code">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
        </div>

        {{-- Guest & Status --}}
        <div class="r-guest-strip">
            <div>
                <span class="r-guest-lbl">Guest</span>
                <span class="r-guest-val">{{ $booking->guest_name }}</span>
            </div>
            <div style="display:flex;align-items:center;gap:8px">
                <span class="r-type-badge {{ $booking->type === 'walk_in' ? 'r-type-walkin' : 'r-type-reserve' }}">{{ $booking->type === 'walk_in' ? 'Walk-in' : 'Reserve' }}</span>
                <span class="r-status r-status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
            </div>
        </div>

        {{-- Stay details grid --}}
        <div class="r-section-label">Stay Details</div>
        <div class="r-grid">
            <div class="r-cell">
                <span class="r-cell-lbl">Room</span>
                <span class="r-cell-val">{{ $booking->room->room_number ?? '—' }}</span>
            </div>
            <div class="r-cell">
                <span class="r-cell-lbl">Type</span>
                <span class="r-cell-val">{{ $booking->room->roomType->name ?? '—' }}</span>
            </div>
            <div class="r-cell">
                <span class="r-cell-lbl">Floor</span>
                <span class="r-cell-val">{{ $booking->room->floor ?? '—' }}</span>
            </div>
            <div class="r-cell">
                <span class="r-cell-lbl">Guests</span>
                <span class="r-cell-val">{{ $booking->guest_count }}</span>
            </div>
            <div class="r-cell">
                <span class="r-cell-lbl">Check-in</span>
                <span class="r-cell-val r-mono">{{ $checkIn->format('M d, Y') }}</span>
            </div>
            <div class="r-cell">
                <span class="r-cell-lbl">Check-out</span>
                <span class="r-cell-val r-mono">{{ $checkOut->format('M d, Y') }}</span>
            </div>
            <div class="r-cell">
                <span class="r-cell-lbl">Nights</span>
                <span class="r-cell-val r-mono">{{ $nights }}</span>
            </div>
            <div class="r-cell">
                <span class="r-cell-lbl">Booked</span>
                <span class="r-cell-val r-mono">{{ $booking->created_at->format('M d, Y') }}</span>
            </div>
        </div>

        {{-- Pricing breakdown --}}
        <div class="r-section-label">Charges</div>
        <div class="r-charge-table">
            <div class="r-charge-head">
                <span>Description</span>
                <span>Rate</span>
                <span>Nights</span>
                <span>Amount</span>
            </div>
            <div class="r-charge-row">
                <span class="r-charge-desc">Room — {{ $booking->room->roomType->name ?? '—' }}</span>
                <span class="r-mono">₱{{ number_format($ratePerNight, 2) }}</span>
                <span class="r-mono">{{ $nights }}</span>
                <span class="r-mono r-charge-amt">₱{{ number_format($booking->total_price, 2) }}</span>
            </div>
        </div>

        {{-- Payment info --}}
        @if($booking->payment_method)
        <div class="r-section-label">Payment</div>
        <div class="r-payment-grid">
            <div class="r-pay-left">
                <div class="r-pay-row">
                    <span class="r-pay-lbl">Method</span>
                    <span class="r-pay-val">{{ $booking->payment_method_label }}</span>
                </div>
                @if($booking->transaction_id)
                <div class="r-pay-row">
                    <span class="r-pay-lbl">Transaction ID</span>
                    <span class="r-pay-val r-mono">{{ $booking->transaction_id }}</span>
                </div>
                @endif
                @if($booking->payment_date)
                <div class="r-pay-row">
                    <span class="r-pay-lbl">Date</span>
                    <span class="r-pay-val r-mono">{{ $booking->payment_date->format('M d, Y') }}</span>
                </div>
                @endif
            </div>
            <div class="r-pay-right">
                <div class="r-pay-row">
                    <span class="r-pay-lbl">Paid</span>
                    <span class="r-pay-val r-mono r-green">₱{{ number_format($booking->amount_paid, 2) }}</span>
                </div>
                <div class="r-pay-row">
                    <span class="r-pay-lbl">Balance</span>
                    <span class="r-pay-val r-mono {{ $balance > 0 ? 'r-red' : 'r-green' }}">₱{{ number_format($balance, 2) }}</span>
                </div>
                <div class="r-pay-row">
                    <span class="r-pay-lbl">Status</span>
                    <span class="bk-pay-badge {{ $booking->payment_status_badge }}">{{ ucfirst($booking->payment_status) }}</span>
                </div>
            </div>
        </div>
        @if($booking->payment_notes)
        <div class="r-notes">
            <span class="r-notes-lbl">Notes</span>
            <p>{{ $booking->payment_notes }}</p>
        </div>
        @endif
        @endif

        {{-- Special requests --}}
        @if($booking->special_requests)
        <div class="r-section-label">Special Requests</div>
        <div class="r-notes">
            <p>{{ $booking->special_requests }}</p>
        </div>
        @endif

        {{-- Total --}}
        <div class="r-total-bar">
            <span class="r-total-label">Total Amount</span>
            <span class="r-total-val">₱{{ number_format($booking->total_price, 2) }}</span>
        </div>

        {{-- Footer --}}
        <div class="r-footer">
            <p>Thank you for choosing <strong>InnKeep</strong>. We look forward to welcoming you.</p>
            <span>Generated {{ now()->format('M d, Y \a\t h:i A') }}</span>
        </div>
    </div>
</div>

<style>
/* Page */
.receipt-page { max-width: 740px; margin: 0 auto; }

/* Top bar */
.receipt-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 10px;
}
.rback {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: .82rem;
    font-weight: 500;
    color: var(--text-muted);
    text-decoration: none;
    transition: color .2s;
}
.rback:hover { color: var(--gold); }

.receipt-topbar-actions { display: flex; align-items: center; gap: 8px; }
.rlink {
    font-size: .78rem;
    font-weight: 600;
    color: var(--text-muted);
    text-decoration: none;
    padding: 7px 14px;
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-sm);
    transition: all .2s;
}
.rlink:hover { border-color: var(--gold); color: var(--gold); }

.rbtn-pdf {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: .78rem;
    font-weight: 600;
    color: #fff;
    background: var(--gold);
    padding: 7px 16px;
    border-radius: var(--radius-sm);
    text-decoration: none;
    transition: all .2s;
}
.rbtn-pdf:hover { background: #9e8224; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(184,154,46,.25); }

/* Card */
.rcard {
    background: var(--surface);
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-lg);
    overflow: hidden;
}

/* Card header */
.rcard-head {
    padding: 32px 36px 24px;
    background: var(--bg-secondary);
    border-bottom: 1px solid var(--border-soft);
}
.rcard-brand {
    font-family: 'Playfair Display', serif;
    font-size: 1.7rem;
    font-weight: 700;
    color: var(--gold);
    letter-spacing: .04em;
}
.rcard-subtitle {
    font-size: .78rem;
    text-transform: uppercase;
    letter-spacing: .16em;
    color: var(--text-muted);
    font-weight: 600;
    margin-top: 4px;
}

/* Ref bar */
.r-refbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 20px 28px 0;
    padding: 12px 18px;
    border: 2px dashed var(--gold);
    border-radius: var(--radius-md);
    background: var(--gold-dim);
}
.r-refbar-label {
    font-size: .66rem;
    text-transform: uppercase;
    letter-spacing: .16em;
    color: var(--text-muted);
    font-weight: 700;
}
.r-refbar-code {
    font-family: 'JetBrains Mono', monospace;
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--gold);
    letter-spacing: .06em;
}

/* Guest strip */
.r-guest-strip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 20px 28px;
    padding: 14px 18px;
    background: var(--bg-secondary);
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-md);
}
.r-guest-lbl {
    display: block;
    font-size: .62rem;
    text-transform: uppercase;
    letter-spacing: .14em;
    color: var(--text-muted);
    font-weight: 700;
    margin-bottom: 2px;
}
.r-guest-val {
    font-size: .95rem;
    font-weight: 600;
    color: var(--text-primary);
}
.r-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: var(--radius-full);
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
}
.r-status-pending     { background: #FEF3C7; color: #92400E; }
.r-status-approved    { background: #D1FAE5; color: #065F46; }
.r-status-confirmed   { background: #DBEAFE; color: #1E40AF; }
.r-status-checked_in  { background: #D1FAE5; color: #065F46; }
.r-status-checked_out { background: #F3F4F6; color: #374151; }
.r-status-cancelled   { background: #FEE2E2; color: #991B1B; }
.r-status-rejected    { background: #FEE2E2; color: #991B1B; }

/* Type badge */
.r-type-badge {
    display: inline-block;
    font-size: .62rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    padding: 4px 10px;
    border-radius: var(--radius-full);
}
.r-type-reserve {
    background: rgba(184,154,46,.1);
    color: #92400E;
    border: 1px solid rgba(184,154,46,.25);
}
.r-type-walkin {
    background: rgba(5,150,105,.08);
    color: #065F46;
    border: 1px solid rgba(5,150,105,.2);
}

/* Section label */
.r-section-label {
    font-size: .66rem;
    text-transform: uppercase;
    letter-spacing: .16em;
    color: var(--text-muted);
    font-weight: 700;
    padding: 0 28px;
    margin-bottom: 10px;
    margin-top: 24px;
}

/* Info grid */
.r-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1px;
    background: var(--border-soft);
    border-top: 1px solid var(--border-soft);
    border-bottom: 1px solid var(--border-soft);
    margin: 0 28px;
}
.r-cell {
    background: var(--surface);
    padding: 14px 16px;
}
.r-cell-lbl {
    display: block;
    font-size: .60rem;
    text-transform: uppercase;
    letter-spacing: .14em;
    color: var(--text-muted);
    font-weight: 700;
    margin-bottom: 4px;
}
.r-cell-val {
    font-size: .88rem;
    font-weight: 500;
    color: var(--text-primary);
}
.r-mono { font-family: 'JetBrains Mono', monospace; font-weight: 600; }

/* Charge table */
.r-charge-table {
    margin: 0 28px;
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-sm);
    overflow: hidden;
}
.r-charge-head,
.r-charge-row {
    display: grid;
    grid-template-columns: 1fr 110px 70px 110px;
    gap: 0;
}
.r-charge-head {
    background: var(--bg-secondary);
    border-bottom: 1px solid var(--border-soft);
}
.r-charge-head span,
.r-charge-row span {
    padding: 10px 14px;
    font-size: .72rem;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: var(--text-muted);
    font-weight: 700;
}
.r-charge-row span {
    font-size: .84rem;
    font-weight: 500;
    color: var(--text-primary);
}
.r-charge-row { border-bottom: 1px solid var(--border-soft); }
.r-charge-desc { font-weight: 500 !important; }
.r-charge-amt { color: var(--gold) !important; font-weight: 700 !important; }

/* Payment grid */
.r-payment-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: var(--border-soft);
    border-top: 1px solid var(--border-soft);
    border-bottom: 1px solid var(--border-soft);
    margin: 0 28px;
}
.r-pay-left,
.r-pay-right {
    background: var(--surface);
    padding: 14px 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.r-pay-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.r-pay-lbl {
    font-size: .72rem;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: var(--text-muted);
    font-weight: 600;
}
.r-pay-val {
    font-size: .85rem;
    font-weight: 500;
    color: var(--text-primary);
}
.r-green { color: #059669 !important; }
.r-red   { color: #DC2626 !important; }

/* Notes */
.r-notes {
    margin: 10px 28px;
    padding: 12px 16px;
    background: var(--bg-secondary);
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-sm);
}
.r-notes p {
    font-size: .84rem;
    color: var(--text-secondary);
    line-height: 1.5;
}
.r-notes-lbl {
    font-size: .62rem;
    text-transform: uppercase;
    letter-spacing: .12em;
    color: var(--text-muted);
    font-weight: 700;
    display: block;
    margin-bottom: 4px;
}

/* Total bar */
.r-total-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 28px 28px 0;
    padding: 18px 20px;
    background: var(--gold-dim);
    border: 1px solid var(--gold);
    border-radius: var(--radius-md);
}
.r-total-label {
    font-size: .72rem;
    text-transform: uppercase;
    letter-spacing: .14em;
    color: var(--text-muted);
    font-weight: 700;
}
.r-total-val {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gold);
}

/* Footer */
.r-footer {
    padding: 24px 28px;
    margin-top: 28px;
    border-top: 1px dashed var(--border-soft);
    text-align: center;
}
.r-footer p {
    font-size: .85rem;
    color: var(--text-muted);
    line-height: 1.5;
}
.r-footer span {
    display: block;
    margin-top: 6px;
    font-size: .72rem;
    color: var(--text-muted);
    opacity: .7;
}

/* Responsive */
@media (max-width: 600px) {
    .rcard-head { padding: 24px 20px 18px; }
    .r-refbar { margin: 16px 16px 0; }
    .r-guest-strip { margin: 16px; }
    .r-section-label { padding: 0 16px; }
    .r-grid { grid-template-columns: repeat(2, 1fr); margin: 0 16px; }
    .r-charge-table { margin: 0 16px; }
    .r-charge-head,
    .r-charge-row { grid-template-columns: 1fr 80px 50px 90px; }
    .r-payment-grid { grid-template-columns: 1fr; margin: 0 16px; }
    .r-notes { margin: 10px 16px; }
    .r-total-bar { margin: 20px 16px 0; }
    .r-footer { padding: 20px 16px; }
    .receipt-topbar { padding: 0; }
}

/* Print */
@media print {
    body { background: #fff !important; }
    .page-shell { display: block !important; }
    .topbar, .receipt-topbar, .logout-form, .topbar-profile { display: none !important; }
    .content { padding: 0 !important; margin: 0 !important; }
    .receipt-page { max-width: 100% !important; margin: 0 !important; }
    .rcard { border: none !important; box-shadow: none !important; }
    .rcard-head { background: #f5f5f0 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .r-refbar { border-color: #B89A2E !important; background: #FAFAF8 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .r-total-bar { background: #FAFAF8 !important; border-color: #B89A2E !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .r-status, .bk-type-badge, .bk-pay-badge { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .r-charge-table, .r-grid, .r-payment-grid { break-inside: avoid; }
}
</style>
@endsection