<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt — Booking #{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 13px;
            color: #1a1a2e;
            background: #ffffff;
            padding: 40px 48px;
            line-height: 1.5;
        }

        /* ── Header ── */
        .header {
            display: flex; /* dompdf uses block, handled below */
            border-bottom: 3px solid #c9a84c;
            padding-bottom: 18px;
            margin-bottom: 24px;
        }
        .header-left { float: left; }
        .header-right { float: right; text-align: right; }
        .clearfix::after { content: ''; display: table; clear: both; }

        .brand {
            font-size: 28px;
            font-weight: bold;
            color: #c9a84c;
            letter-spacing: 2px;
        }

        .hotel-address {
            font-size: 11px;
            color: #666;
            margin-top: 4px;
        }

        .receipt-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #888;
            font-weight: bold;
        }

        .receipt-number {
            font-size: 20px;
            font-weight: bold;
            color: #1a1a2e;
            margin-top: 2px;
            font-family: 'DejaVu Sans Mono', monospace;
        }

        .receipt-date {
            font-size: 11px;
            color: #666;
            margin-top: 4px;
        }

        /* ── Section Title ── */
        .section-title {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #c9a84c;
            font-weight: bold;
            margin-bottom: 8px;
            border-bottom: 1px solid #e8e0d0;
            padding-bottom: 4px;
        }

        /* ── Info Grid ── */
        .info-grid {
            width: 100%;
            margin-bottom: 28px;
        }

        .info-left {
            float: left;
            width: 48%;
        }

        .info-right {
            float: right;
            width: 48%;
        }

        .info-name {
            font-size: 16px;
            font-weight: bold;
            color: #1a1a2e;
            margin-bottom: 4px;
        }

        .info-sub {
            font-size: 11px;
            color: #555;
            margin-bottom: 2px;
        }

        .info-row {
            display: table;
            width: 100%;
            padding: 5px 0;
            border-bottom: 1px solid #f0ede8;
            font-size: 12px;
        }

        .info-row-label {
            display: table-cell;
            color: #888;
            width: 50%;
            font-size: 11px;
        }

        .info-row-value {
            display: table-cell;
            color: #1a1a2e;
            text-align: right;
            font-weight: 500;
        }

        /* ── Status Badge ── */
        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .badge-reserved  { background: #dbeafe; color: #1d4ed8; }
        .badge-confirmed { background: #dcfce7; color: #15803d; }
        .badge-checked_in { background: #fef9c3; color: #a16207; }
        .badge-checked_out { background: #f3f4f6; color: #6b7280; }
        .badge-cancelled { background: #fee2e2; color: #b91c1c; }

        /* ── Table ── */
        .line-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .line-table th {
            background: #f5f1e8;
            color: #555;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 9px 12px;
            text-align: left;
            border-bottom: 2px solid #e8e0d0;
        }

        .line-table td {
            padding: 11px 12px;
            border-bottom: 1px solid #f0ede8;
            font-size: 12px;
            color: #1a1a2e;
            vertical-align: middle;
        }

        .line-table .text-right { text-align: right; }

        .mono { font-family: 'DejaVu Sans Mono', monospace; }

        /* ── Total Block ── */
        .total-block {
            background: #fdf8ee;
            border: 1px solid #e8d98a;
            border-top: 3px solid #c9a84c;
            padding: 14px 20px;
            text-align: right;
        }

        .total-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #888;
            font-weight: bold;
        }

        .total-amount {
            font-size: 26px;
            font-weight: bold;
            color: #c9a84c;
            font-family: 'DejaVu Sans Mono', monospace;
            margin-top: 4px;
        }

        /* ── Footer ── */
        .footer {
            margin-top: 36px;
            padding-top: 18px;
            border-top: 1px solid #e8e0d0;
            text-align: center;
        }

        .footer-message {
            font-size: 13px;
            color: #333;
            font-style: italic;
        }

        .footer-note {
            font-size: 10px;
            color: #aaa;
            margin-top: 6px;
        }

        .watermark-line {
            text-align: center;
            margin-top: 28px;
            font-size: 10px;
            color: #ccc;
            letter-spacing: 3px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header clearfix">
        <div class="header-left">
            <div class="brand">InnKeep</div>
            <div class="hotel-address">Premium Hotel Management System</div>
        </div>
        <div class="header-right">
            <div class="receipt-label">Official Receipt</div>
            <div class="receipt-number">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</div>
            <div class="receipt-date">Issued: {{ now()->format('F d, Y') }}</div>
        </div>
    </div>

    {{-- Guest & Booking Info --}}
    <div class="info-grid clearfix">
        <div class="info-left">
            <div class="section-title">Room Information</div>
            <div class="info-name">Room {{ $booking->room->room_number ?? '—' }}</div>
            <div class="info-sub">{{ $booking->room->roomType->name ?? '—' }} &middot; Floor {{ $booking->room->floor ?? '—' }}</div>
            <div class="info-sub">Max occupancy: {{ $booking->room->roomType->max_occupancy ?? '—' }} guests</div>
        </div>
        <div class="info-right">
            <div class="section-title">Booking Information</div>
            <div class="info-row clearfix">
                <span class="info-row-label">Number of Guests</span>
                <span class="info-row-value mono">{{ $booking->guest_count }} {{ $booking->guest_count == 1 ? 'guest' : 'guests' }}</span>
            </div>
            <div class="info-row clearfix">
                <span class="info-row-label">Status</span>
                <span class="info-row-value">
                    @php $badgeClass = 'badge-' . $booking->status; @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($booking->status) }}</span>
                </span>
            </div>
            <div class="info-row clearfix">
                <span class="info-row-label">Booking ID</span>
                <span class="info-row-value mono">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="info-row clearfix">
                <span class="info-row-label">Booking Date</span>
                <span class="info-row-value mono">{{ $booking->created_at->format('M d, Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Line Items Table --}}
    <div class="section-title">Charges</div>
    @php
        $checkIn      = \Carbon\Carbon::parse($booking->check_in_date);
        $checkOut     = \Carbon\Carbon::parse($booking->check_out_date);
        $nights       = max(1, $checkIn->diffInDays($checkOut));
        $ratePerNight = $booking->room->roomType->base_price ?? 0;
    @endphp

    <table class="line-table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Room Type</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th class="text-right">Nights</th>
                <th class="text-right">Rate / Night</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Room Accommodation</td>
                <td>{{ $booking->room->roomType->name ?? '—' }}</td>
                <td class="mono">{{ $checkIn->format('M d, Y') }}</td>
                <td class="mono">{{ $checkOut->format('M d, Y') }}</td>
                <td class="mono text-right">{{ $nights }}</td>
                <td class="mono text-right">&#8369;{{ number_format($ratePerNight, 2) }}</td>
                <td class="mono text-right">&#8369;{{ number_format($booking->total_price, 2) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Total --}}
    <div class="total-block">
        <div class="total-label">Total Amount Due</div>
        <div class="total-amount">&#8369;{{ number_format($booking->total_price, 2) }}</div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <div class="footer-message">"Thank you for choosing InnKeep. We look forward to welcoming you."</div>
        <div class="footer-note">This is an automatically generated receipt. Generated on {{ now()->format('F d, Y \a\t h:i A') }}.</div>
    </div>

    <div class="watermark-line">· InnKeep Hotel Management ·</div>

</body>
</html>
