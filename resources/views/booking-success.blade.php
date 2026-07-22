<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnKeep — Booking Confirmed</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Playfair+Display:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 15px; -webkit-font-smoothing: antialiased; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #FAFAF8; padding: 24px; }

        .abs-orb { position: fixed; border-radius: 50%; pointer-events: none; z-index: 0; }
        .abs-orb-1 { top: -80px; right: -60px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(184,154,46,.06) 0%, transparent 70%); }
        .abs-orb-2 { bottom: -60px; left: -80px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(5,150,105,.04) 0%, transparent 70%); }
        .abs-ring { top: 20%; left: -40px; width: 100px; height: 100px; border: 1px solid rgba(184,154,46,.08); border-radius: 50%; position: fixed; pointer-events: none; }
        .abs-line { position: fixed; top: 50%; left: 0; right: 0; height: 1px; background: linear-gradient(90deg, transparent, rgba(184,154,46,.06), transparent); pointer-events: none; z-index: 0; }

        .card { background: #fff; border: 1px solid #EDEBE6; border-radius: 20px; max-width: 520px; width: 100%; overflow: hidden; box-shadow: 0 8px 30px rgba(0,0,0,.06); animation: rise .5s ease; position: relative; z-index: 1; }
        @keyframes rise { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* Header */
        .card-header { padding: 36px 32px 28px; text-align: center; background: #FAFAF8; border-bottom: 1px solid #EDEBE6; position: relative; }
        .card-header::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #059669, #B89A2E); }
        .seal { width: 64px; height: 64px; border-radius: 50%; background: #ECFDF5; border: 2px solid #A7F3D0; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .seal svg { width: 32px; height: 32px; color: #059669; }
        .brand-name { font-size: .70rem; text-transform: uppercase; letter-spacing: .16em; color: #B89A2E; font-weight: 600; margin-bottom: 8px; }
        .card-header h1 { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: #1A1814; }
        .card-header h1 em { color: #059669; font-style: italic; }

        /* Reservation code */
        .ref-bar { display: flex; align-items: center; justify-content: space-between; padding: 14px 18px; border: 2px dashed #E5E0D8; border-radius: 10px; margin: 24px 32px 0; }
        .ref-bar .label { font-size: .72rem; text-transform: uppercase; letter-spacing: .14em; color: #9C9588; font-weight: 600; }
        .ref-bar .code { font-family: 'JetBrains Mono', monospace; font-size: 1.15rem; font-weight: 700; color: #B89A2E; letter-spacing: .08em; }

        /* Body */
        .card-body { padding: 24px 32px; }

        /* Info grid */
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1px; background: #EDEBE6; border: 1px solid #EDEBE6; border-radius: 10px; overflow: hidden; margin-bottom: 20px; }
        .info-cell { background: #fff; padding: 14px 18px; }
        .info-cell .lbl { font-size: .60rem; text-transform: uppercase; letter-spacing: .18em; color: #B8B2A8; font-weight: 700; margin-bottom: 4px; }
        .info-cell .val { font-size: .90rem; color: #1A1814; font-weight: 500; }
        .info-cell .val.gold { color: #B89A2E; font-family: 'JetBrains Mono', monospace; font-weight: 600; }

        /* Status badge */
        .status-wrap { display: flex; justify-content: center; margin-bottom: 16px; }
        .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 100px; font-size: .75rem; font-weight: 600; color: #059669; }
        .status-dot { width: 6px; height: 6px; border-radius: 50%; background: #059669; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(5,150,105,.4); } 50% { box-shadow: 0 0 0 6px rgba(5,150,105,0); } }

        /* Payment strip */
        .price-strip { display: flex; align-items: center; justify-content: space-between; padding: 14px 18px; background: #F0FDF4; border: 1px solid #A7F3D0; border-radius: 10px; margin-bottom: 20px; }
        .price-strip .left { font-size: .78rem; color: #059669; font-weight: 600; }
        .price-strip .right { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: #059669; font-weight: 700; }

        /* Footer */
        .card-footer { padding: 20px 32px; border-top: 1px dashed #E5E0D8; }
        .ci-co { display: flex; justify-content: space-between; }
        .ci-co div { text-align: center; }
        .ci-co .lbl { font-size: .60rem; text-transform: uppercase; letter-spacing: .14em; color: #B8B2A8; font-weight: 600; margin-bottom: 2px; }
        .ci-co .val { font-family: 'JetBrains Mono', monospace; font-size: .88rem; color: #1A1814; font-weight: 600; }

        /* Guest info */
        .guest-row { display: flex; align-items: center; justify-content: space-between; padding: 12px 18px; background: #FAFAF8; border: 1px solid #EDEBE6; border-radius: 10px; margin-bottom: 16px; }
        .guest-row .lbl { font-size: .68rem; text-transform: uppercase; letter-spacing: .14em; color: #9C9588; font-weight: 600; }
        .guest-row .val { font-size: .88rem; color: #1A1814; font-weight: 500; }

        /* Actions */
        .actions { display: flex; gap: 12px; padding: 0 32px 32px; }
        .btn-gold { flex: 1; padding: 12px; background: linear-gradient(135deg, #B89A2E, #8B6914); color: #fff; border: none; border-radius: 8px; font-family: 'Inter', sans-serif; font-size: .82rem; font-weight: 700; cursor: pointer; text-decoration: none; text-align: center; transition: all .25s ease; }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(184,154,46,.3); color: #fff; }
        .btn-outline { flex: 1; padding: 12px; background: transparent; border: 1px solid #E5E0D8; border-radius: 8px; font-family: 'Inter', sans-serif; font-size: .82rem; font-weight: 600; color: #57534E; cursor: pointer; text-decoration: none; text-align: center; transition: all .2s; }
        .btn-outline:hover { border-color: #B89A2E; color: #B89A2E; }

        /* Special requests */
        .special-requests { padding: 12px 18px; background: #FAFAF8; border: 1px solid #EDEBE6; border-radius: 10px; margin-bottom: 16px; }
        .special-requests .lbl { font-size: .68rem; text-transform: uppercase; letter-spacing: .14em; color: #9C9588; font-weight: 600; margin-bottom: 4px; }
        .special-requests .val { font-size: .85rem; color: #57534E; line-height: 1.5; }

        /* Note */
        .note { text-align: center; font-size: .78rem; color: #9C9588; margin-top: 12px; line-height: 1.5; padding: 0 32px 24px; }

        @media (max-width: 560px) {
            .card-header { padding: 28px 20px 22px; }
            .ref-bar { margin: 20px 20px 0; }
            .card-body { padding: 20px; }
            .card-footer { padding: 16px 20px; }
            .actions { padding: 0 20px 24px; flex-direction: column; }
            .info-grid { grid-template-columns: 1fr; }
            .ci-co { flex-direction: column; gap: 12px; }
        }
    </style>
</head>
<body>
<div class="abs-orb abs-orb-1"></div>
<div class="abs-orb abs-orb-2"></div>
<div class="abs-orb abs-ring"></div>
@php
    $isWalkIn = ($booking->type ?? 'reserve') === 'walk_in';
@endphp

<div class="abs-line"></div>

<div class="card">
    <div class="card-header">
        <div class="seal" @if($isWalkIn) style="background:#ECFDF5;border-color:#A7F3D0" @endif>
            @if($isWalkIn)
                <svg viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            @else
                <svg viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            @endif
        </div>
        <p class="brand-name">InnKeep Hotel</p>
        <h1>Booking <em>{{ $isWalkIn ? 'Submitted' : 'Confirmed' }}</em></h1>
    </div>

    <div class="ref-bar">
        @if($isWalkIn)
            <span class="label">Walk-in Reference</span>
            <span class="code" style="color:#065F46">WKN-{{ now()->format('Y') }}-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
        @else
            <span class="label">Reservation Code</span>
            <span class="code">{{ $booking->reservation_code }}</span>
        @endif
    </div>

    @if($isWalkIn)
    <div style="margin:20px 28px 0;padding:14px 16px;background:#ECFDF5;border:1px solid #A7F3D0;border-radius:10px;display:flex;align-items:flex-start;gap:12px">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div>
            <strong style="font-size:.88rem;color:#065F46;display:block;margin-bottom:2px">Walk-in Booking — Awaiting Approval</strong>
            <p style="font-size:.8rem;color:#065F46;opacity:.85;margin:0;line-height:1.4">Your walk-in booking has been submitted and is pending admin approval. You'll receive a notification once it's confirmed.</p>
        </div>
    </div>
    @endif

    <div class="card-body">
        <div class="guest-row">
            <span class="lbl">Guest</span>
            <span class="val">{{ $booking->guest_name }}</span>
        </div>
        <div class="guest-row">
            <span class="lbl">Booking Type</span>
            <span class="val" style="font-weight:600;color:{{ $isWalkIn ? '#059669' : '#B89A2E' }}">{{ $isWalkIn ? 'Walk-in' : 'Reserve' }}</span>
        </div>

        <div class="info-grid">
            <div class="info-cell">
                <div class="lbl">Room</div>
                <div class="val">{{ $booking->room->room_number ?? '—' }}</div>
            </div>
            <div class="info-cell">
                <div class="lbl">Type</div>
                <div class="val">{{ $booking->room->roomType->name ?? $booking->room_type }}</div>
            </div>
            <div class="info-cell">
                <div class="lbl">Check-in</div>
                <div class="val" style="font-family:'JetBrains Mono',monospace;font-weight:600">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }}</div>
            </div>
            <div class="info-cell">
                <div class="lbl">Check-out</div>
                <div class="val" style="font-family:'JetBrains Mono',monospace;font-weight:600">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</div>
            </div>
            <div class="info-cell">
                <div class="lbl">Nights</div>
                <div class="val" style="font-family:'JetBrains Mono',monospace;font-weight:600">
                    @php $nights = max(1, \Carbon\Carbon::parse($booking->check_in_date)->diffInDays(\Carbon\Carbon::parse($booking->check_out_date))); @endphp
                    {{ $nights }} {{ $nights == 1 ? 'night' : 'nights' }}
                </div>
            </div>
            <div class="info-cell">
                <div class="lbl">Guests</div>
                <div class="val">{{ $booking->guest_count }} {{ $booking->guest_count == 1 ? 'guest' : 'guests' }}</div>
            </div>
        </div>

        @if($booking->special_requests)
        <div class="special-requests">
            <div class="lbl">Special Requests</div>
            <div class="val">{{ $booking->special_requests }}</div>
        </div>
        @endif

        <div class="status-wrap">
            @if($isWalkIn)
                <span class="status-badge" style="background:#FEF3C7;border-color:#FDE68A;color:#92400E"><span class="status-dot" style="background:#F59E0B"></span> Pending Approval</span>
            @else
                <span class="status-badge"><span class="status-dot"></span> Reservation Pending Confirmation</span>
            @endif
        </div>

        <div class="price-strip">
            <span class="left">Total Amount</span>
            <span class="right">₱{{ number_format($booking->total_price, 2) }}</span>
        </div>

        @if($booking->payment_method)
        <div class="guest-row">
            <span class="lbl">Payment Method</span>
            <span class="val">{{ $booking->payment_method_label }}</span>
        </div>
        @if($booking->amount_paid > 0)
        <div class="guest-row">
            <span class="lbl">Amount Paid</span>
            <span class="val" style="color:#059669;font-weight:600">₱{{ number_format($booking->amount_paid, 2) }}</span>
        </div>
        @endif
        @endif
    </div>

    <div class="card-footer">
        <div class="ci-co">
            <div>
                <div class="lbl">Check-in</div>
                <div class="val">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }}</div>
            </div>
            <div>
                <div class="lbl">Check-out</div>
                <div class="val">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</div>
            </div>
        </div>
    </div>

    <div class="actions">
        @auth
            <a href="{{ route('bookings.receipt', $booking) }}" class="btn-gold">View Receipt</a>
            <a href="{{ route('dashboard') }}" class="btn-outline">Dashboard</a>
        @else
            <a href="{{ route('welcome') }}" class="btn-gold">Back to Home</a>
            <a href="{{ route('login') }}" class="btn-outline">Sign In</a>
        @endauth
    </div>

    <p class="note">@if($isWalkIn)Your walk-in reference is shown above for your records.@elseA confirmation email has been sent to your registered email address.<br>Please keep your reservation code for reference.@endif</p>
</div>
</body>
</html>
