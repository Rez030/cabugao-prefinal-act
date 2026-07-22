<form method="POST" action="{{ isset($booking) ? route('bookings.update', $booking) : route('bookings.store') }}" class="booking-form" id="booking-form">
    @csrf
    @if(isset($booking))
        @method('PUT')
    @endif

    {{-- ── Grid layout: two columns ──────────────────────────── --}}
    <div class="booking-form-grid">

        {{-- Room select --}}
        <div class="form-group">
            <label for="room_id">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Room
                </span>
            </label>
            <div class="select-wrapper">
                <select name="room_id" id="room_id">
                    <option value="" disabled {{ old('room_id', $booking->room_id ?? '') == '' ? 'selected' : '' }}>— Select a room —</option>
                    @foreach($rooms as $room)
                        <option
                            value="{{ $room->id }}"
                            data-price="{{ $room->roomType->base_price ?? 0 }}"
                            data-type="{{ $room->roomType->name ?? '' }}"
                            data-floor="{{ $room->floor }}"
                            data-max="{{ $room->roomType->max_occupancy ?? 1 }}"
                            {{ old('room_id', $booking->room_id ?? '') == $room->id ? 'selected' : '' }}
                        >
                            Room {{ $room->room_number }} — {{ $room->roomType->name ?? 'N/A' }} (Floor {{ $room->floor }})
                        </option>
                    @endforeach
                </select>
                <span class="select-chevron">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
            </div>
            @error('room_id')<small class="error-text">{{ $message }}</small>@enderror

            {{-- Room quick-info card --}}
            <div class="room-quick-info" id="room-quick-info" style="display:none;">
                <div class="rqi-item">
                    <span class="rqi-label">Type</span>
                    <span class="rqi-value" id="rqi-type">—</span>
                </div>
                <div class="rqi-item">
                    <span class="rqi-label">Floor</span>
                    <span class="rqi-value" id="rqi-floor">—</span>
                </div>
                <div class="rqi-item">
                    <span class="rqi-label">Rate / Night</span>
                    <span class="rqi-value gold-text" id="rqi-price">—</span>
                </div>
                <div class="rqi-item">
                    <span class="rqi-label">Max Guests</span>
                    <span class="rqi-value" id="rqi-max">—</span>
                </div>
            </div>
        </div>

        {{-- Guest name --}}
        <div class="form-group">
            <label for="guest_name">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Guest Name
                </span>
            </label>
            <input
                type="text"
                name="guest_name"
                id="guest_name"
                value="{{ old('guest_name', $booking->guest_name ?? '') }}"
                placeholder="Enter guest full name"
                maxlength="255"
            >
            @error('guest_name')<small class="error-text">{{ $message }}</small>@enderror
        </div>

        {{-- Guest count stepper --}}
        <div class="form-group">
            <label for="guest_count">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Number of Guests
                </span>
            </label>
            <div class="stepper-wrapper">
                <button type="button" class="stepper-btn" id="guest-minus" aria-label="Decrease guests">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <input
                    type="number"
                    name="guest_count"
                    id="guest_count"
                    min="1"
                    max="1"
                    value="{{ old('guest_count', $booking->guest_count ?? 1) }}"
                    class="stepper-input"
                    readonly
                >
                <button type="button" class="stepper-btn" id="guest-plus" aria-label="Increase guests">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
            </div>
            <small class="form-hint" id="guest-capacity-hint">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Select a room to see capacity
            </small>
            <div class="capacity-bar-wrap" id="capacity-bar-wrap">
                <div class="capacity-bar-track">
                    <div class="capacity-bar-fill" id="capacity-bar-fill" style="width:0%"></div>
                </div>
                <div class="capacity-label">
                    <span>Occupancy</span>
                    <span class="cap-val" id="capacity-bar-label">0 / 0</span>
                </div>
            </div>
            @error('guest_count')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        {{-- Check-in date --}}
        <div class="form-group">
            <label for="check_in_date">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Check-in Date
                </span>
            </label>
            <input
                type="date"
                name="check_in_date"
                id="check_in_date"
                min="{{ isset($booking) && $booking->check_in_date < date('Y-m-d') ? \Carbon\Carbon::parse($booking->check_in_date)->format('Y-m-d') : date('Y-m-d') }}"
                value="{{ old('check_in_date', isset($booking) ? \Carbon\Carbon::parse($booking->check_in_date)->format('Y-m-d') : '') }}"
                placeholder="YYYY-MM-DD"
            >
            <small class="form-hint">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Earliest date: today ({{ date('M j, Y') }})
            </small>
            @error('check_in_date')<small class="error-text">{{ $message }}</small>@enderror
        </div>

        {{-- Check-out date --}}
        <div class="form-group">
            <label for="check_out_date">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Check-out Date
                </span>
            </label>
            <input
                type="date"
                name="check_out_date"
                id="check_out_date"
                min="{{ isset($booking) && $booking->check_out_date <= date('Y-m-d') ? \Carbon\Carbon::parse($booking->check_out_date)->format('Y-m-d') : date('Y-m-d', strtotime('+1 day')) }}"
                value="{{ old('check_out_date', isset($booking) ? \Carbon\Carbon::parse($booking->check_out_date)->format('Y-m-d') : '') }}"
                placeholder="YYYY-MM-DD"
            >
            <small class="form-hint" id="checkout-hint">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Must be after check-in date
            </small>
            @error('check_out_date')<small class="error-text">{{ $message }}</small>@enderror
        </div>

        {{-- Status --}}
        @if(auth()->user()->isAdmin())
        <div class="form-group form-group-full">
            <label for="status">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Booking Status
                </span>
            </label>
            <div class="status-radio-group">
                @php
                    $statuses = [
                        'reserved'   => ['icon' => '📋', 'label' => 'Reserved',    'color' => 'purple'],
                        'pending'    => ['icon' => '⏳', 'label' => 'Pending',     'color' => 'blue'],
                        'confirmed'  => ['icon' => '✅', 'label' => 'Confirmed',   'color' => 'green'],
                        'checked_in' => ['icon' => '🔑', 'label' => 'Checked In',  'color' => 'gold'],
                        'checked_out'=> ['icon' => '🚪', 'label' => 'Checked Out', 'color' => 'muted'],
                        'cancelled'  => ['icon' => '❌', 'label' => 'Cancelled',   'color' => 'red'],
                    ];
                    $currentStatus = old('status', $booking->status ?? 'reserved');
                @endphp
                @foreach($statuses as $val => $info)
                    <label class="status-radio-option status-radio-{{ $info['color'] }} {{ $currentStatus === $val ? 'active' : '' }}" for="status_{{ $val }}">
                        <input type="radio" name="status" id="status_{{ $val }}" value="{{ $val }}" {{ $currentStatus === $val ? 'checked' : '' }}>
                        <span class="status-radio-icon">{{ $info['icon'] }}</span>
                        <span class="status-radio-label">{{ $info['label'] }}</span>
                    </label>
                @endforeach
            </div>
            @error('status')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        @endif

        {{-- Booking Type --}}
        @if(auth()->user()->isAdmin())
        <div class="form-group form-group-full">
            <label>
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Booking Type
                </span>
            </label>
            <div class="status-radio-group">
                @php
                    $types = [
                        'reserve'  => ['icon' => '📋', 'label' => 'Reserve',  'color' => 'purple'],
                        'walk_in'  => ['icon' => '🚶', 'label' => 'Walk-in', 'color' => 'green'],
                    ];
                    $currentType = old('type', $booking->type ?? 'reserve');
                @endphp
                @foreach($types as $val => $info)
                    <label class="status-radio-option status-radio-{{ $info['color'] }} {{ $currentType === $val ? 'active' : '' }}" for="type_{{ $val }}">
                        <input type="radio" name="type" id="type_{{ $val }}" value="{{ $val }}" {{ $currentType === $val ? 'checked' : '' }}>
                        <span class="status-radio-icon">{{ $info['icon'] }}</span>
                        <span class="status-radio-label">{{ $info['label'] }}</span>
                    </label>
                @endforeach
            </div>
            <small class="form-hint">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Walk-in bookings start as <strong>pending</strong> and require approval
            </small>
            @error('type')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        @endif

    </div>{{-- /booking-form-grid --}}

    {{-- ── Price Summary Panel ──────────────────────────────── --}}
    <div class="price-summary-panel" id="price-summary">
        <div class="price-summary-row">
            <div class="price-summary-item">
                <span class="ps-label">Room</span>
                <span class="ps-value" id="ps-room">—</span>
            </div>
            <div class="price-summary-item">
                <span class="ps-label">Duration</span>
                <span class="ps-value" id="ps-nights">— nights</span>
            </div>
            <div class="price-summary-item">
                <span class="ps-label">Guests</span>
                <span class="ps-value" id="ps-guests">—</span>
            </div>
            <div class="price-summary-item">
                <span class="ps-label">Rate/Night</span>
                <span class="ps-value" id="ps-rate">₱ 0.00</span>
            </div>
            <div class="price-summary-item total">
                <span class="ps-label">Estimated Total</span>
                <span class="ps-value mono" id="price-preview">₱ 0.00</span>
            </div>
        </div>
    </div>

    {{-- ── Actions ──────────────────────────────────────────── --}}
    <div class="booking-form-actions">
        <a href="{{ route('bookings.index') }}" class="btn-back">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Bookings
        </a>
        <button class="btn-save" type="submit" id="save-booking-btn">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ isset($booking) ? 'Update Booking' : 'Create Booking' }}
        </button>
    </div>

</form>

{{-- ── Booking form CSS ────────────────────────────────────────────────────────── --}}
<style>
    .booking-form {
        max-width: 860px;
    }

    .booking-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    .form-group { display: grid; gap: 8px; }
    .form-group-full { grid-column: 1 / -1; }

    .form-label-text {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.71rem;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        color: var(--text-muted);
        font-weight: 600;
    }
    .form-label-text svg { opacity: 0.7; }

    /* Select wrapper with custom chevron */
    .select-wrapper {
        position: relative;
    }
    .select-wrapper select {
        padding-right: 36px;
        appearance: none;
        -webkit-appearance: none;
        background-image: none;
        width: 100%;
    }
    .select-chevron {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        pointer-events: none;
        display: flex;
    }

    .form-hint {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.75rem;
        color: var(--text-faint);
        margin-top: 2px;
    }
    .form-hint svg { flex-shrink: 0; opacity: 0.6; }

    /* Room quick-info card */
    .room-quick-info {
        display: flex;
        gap: 0;
        background: rgba(201,168,76,0.06);
        border: 1px solid rgba(201,168,76,0.18);
        border-radius: var(--radius-sm);
        overflow: hidden;
        margin-top: 4px;
        animation: fadeIn 0.25s ease;
    }
    @keyframes fadeIn { from{opacity:0;transform:translateY(-4px)} to{opacity:1;transform:translateY(0)} }

    .rqi-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 3px;
        padding: 10px 12px;
        border-right: 1px solid rgba(201,168,76,0.14);
    }
    .rqi-item:last-child { border-right: none; }
    .rqi-label {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.14em;
        color: var(--text-faint);
        font-weight: 600;
    }
    .rqi-value {
        font-size: 0.85rem;
        color: var(--text-primary);
        font-weight: 500;
    }
    .rqi-value.gold-text { color: var(--gold); font-family: 'JetBrains Mono', monospace; }

    /* Guest count stepper */
    .stepper-wrapper {
        display: flex;
        align-items: center;
        background: rgba(255,255,255,0.06);
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-sm);
        overflow: hidden;
        transition: border-color 0.25s, box-shadow 0.25s;
    }
    .stepper-wrapper:focus-within {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(201,168,76,0.15);
    }
    .stepper-btn {
        width: 44px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.04);
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.2s, color 0.2s;
        font-family: inherit;
    }
    .stepper-btn:hover:not(:disabled) { background: var(--gold-dim); color: var(--gold); }
    .stepper-btn:disabled { opacity: 0.3; cursor: not-allowed; }
    .stepper-input {
        flex: 1;
        background: transparent;
        border: none;
        border-left: 1px solid var(--border-soft);
        border-right: 1px solid var(--border-soft);
        color: var(--text-primary);
        font-family: 'JetBrains Mono', monospace;
        font-size: 1.1rem;
        font-weight: 600;
        text-align: center;
        padding: 10px 8px;
        -moz-appearance: textfield;
        width: 60px;
    }
    .stepper-input::-webkit-outer-spin-button,
    .stepper-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .stepper-input:focus { outline: none; }

    /* Capacity bar */
    .capacity-bar-wrap { margin-top: 8px; display: none; }
    .capacity-bar-wrap.visible { display: block; }
    .capacity-bar-track {
        height: 4px;
        background: rgba(255,255,255,0.08);
        border-radius: 2px;
        overflow: hidden;
        margin-bottom: 5px;
    }
    .capacity-bar-fill {
        height: 100%;
        border-radius: 2px;
        background: var(--gold);
        transition: width 0.3s ease, background 0.3s ease;
    }
    .capacity-bar-fill.full { background: #F07070; }
    .capacity-label {
        font-size: 0.72rem;
        color: var(--text-faint);
        display: flex;
        justify-content: space-between;
    }
    .capacity-label .cap-val { color: var(--gold); font-family: 'JetBrains Mono', monospace; font-weight: 600; }
    .capacity-label .cap-val.at-max { color: #F07070; }

    /* Status radio group */
    .status-radio-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .status-radio-option {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-sm);
        cursor: pointer;
        transition: all 0.2s ease;
        background: var(--surface);
    }
    .status-radio-option input[type="radio"] { display: none; }
    .status-radio-icon { font-size: 1rem; line-height: 1; }
    .status-radio-label { font-size: 0.80rem; font-weight: 500; color: var(--text-muted); transition: color 0.2s; letter-spacing: 0.04em; }

    .status-radio-option:hover { background: var(--surface-hover); border-color: var(--border); }
    .status-radio-option:hover .status-radio-label { color: var(--text-primary); }

    .status-radio-option.active,
    .status-radio-option:has(input:checked) {
        border-color: var(--gold);
        background: var(--gold-dim);
    }
    .status-radio-option.active .status-radio-label,
    .status-radio-option:has(input:checked) .status-radio-label { color: var(--gold-light); }

    .status-radio-red.active,   .status-radio-red:has(input:checked)   { border-color: rgba(240,112,112,0.5); background: rgba(192,57,43,0.10); }
    .status-radio-red.active .status-radio-label,
    .status-radio-red:has(input:checked) .status-radio-label            { color: #F07070; }
    .status-radio-green.active, .status-radio-green:has(input:checked)  { border-color: rgba(111,207,151,0.4); background: rgba(74,180,120,0.10); }
    .status-radio-green.active .status-radio-label,
    .status-radio-green:has(input:checked) .status-radio-label          { color: #6FCF97; }
    .status-radio-blue.active,  .status-radio-blue:has(input:checked)   { border-color: rgba(137,180,248,0.4); background: rgba(80,140,230,0.10); }
    .status-radio-blue.active .status-radio-label,
    .status-radio-blue:has(input:checked) .status-radio-label           { color: #89B4F8; }
    .status-radio-muted.active, .status-radio-muted:has(input:checked)  { border-color: var(--border); background: rgba(255,255,255,0.05); }
    .status-radio-muted.active .status-radio-label,
    .status-radio-muted:has(input:checked) .status-radio-label          { color: var(--text-muted); }
    .status-radio-purple.active, .status-radio-purple:has(input:checked) { border-color: rgba(167,139,250,0.45); background: rgba(124,58,237,0.12); }
    .status-radio-purple.active .status-radio-label,
    .status-radio-purple:has(input:checked) .status-radio-label          { color: #a78bfa; }
    /* Price summary panel */
    .price-summary-panel {
        background: linear-gradient(135deg, rgba(201,168,76,0.07) 0%, rgba(13,27,42,0.5) 100%);
        border: 1px solid rgba(201,168,76,0.25);
        border-radius: var(--radius-md);
        padding: 20px 24px;
        margin-bottom: 28px;
    }

    .price-summary-row {
        display: flex;
        align-items: center;
        gap: 0;
        flex-wrap: wrap;
    }

    .price-summary-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 0 20px;
        border-right: 1px solid rgba(201,168,76,0.15);
        min-width: 120px;
    }
    .price-summary-item:first-child { padding-left: 0; }
    .price-summary-item:last-child  { border-right: none; }
    .price-summary-item.total .ps-value {
        font-family: 'Playfair Display', serif;
        font-size: 1.45rem;
        color: var(--gold);
    }

    .ps-label {
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        color: var(--text-faint);
        font-weight: 600;
    }
    .ps-value {
        font-size: 0.95rem;
        color: var(--text-primary);
        font-weight: 500;
        line-height: 1.2;
    }

    /* Booking form actions */
    .booking-form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.80rem;
        color: var(--text-muted);
        padding: 9px 16px;
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-sm);
        background: transparent;
        text-decoration: none;
        transition: all 0.2s ease;
        font-weight: 500;
    }
    .btn-back:hover { color: var(--text-primary); background: var(--surface-hover); border-color: var(--border); }

    .btn-save {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 13px 32px;
        background: var(--gold);
        color: var(--navy);
        border: none;
        border-radius: var(--radius-sm);
        font-family: 'Inter', sans-serif;
        font-size: 0.83rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        cursor: pointer;
        box-shadow: 0 4px 20px rgba(201,168,76,0.30);
        transition: all 0.2s ease;
    }
    .btn-save:hover {
        background: var(--gold-light);
        box-shadow: 0 6px 28px rgba(201,168,76,0.45);
        transform: translateY(-1px);
    }
    .btn-save:active { transform: translateY(0); }

    /* Date input - highlight today */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(0.6) sepia(1) saturate(3) hue-rotate(10deg);
        cursor: pointer;
        opacity: 0.7;
    }
    input[type="date"]::-webkit-calendar-picker-indicator:hover { opacity: 1; }

    /* Disabled/past date visual hint on focus */
    input[type="date"]:invalid { border-color: rgba(240,112,112,0.5); }

    @media (max-width: 700px) {
        .booking-form-grid { grid-template-columns: 1fr; }
        .price-summary-row { flex-direction: column; gap: 14px; }
        .price-summary-item { border-right: none; border-bottom: 1px solid rgba(201,168,76,0.12); padding: 0 0 14px; }
        .price-summary-item:last-child { border-bottom: none; padding-bottom: 0; }
        .status-radio-group { flex-direction: column; }
        .status-radio-option { width: 100%; }
    }
</style>

<script>
    const checkIn  = document.getElementById('check_in_date');
    const checkOut = document.getElementById('check_out_date');
    const roomSel  = document.getElementById('room_id');
    const preview  = document.getElementById('price-preview');
    const psNights = document.getElementById('ps-nights');
    const psRate   = document.getElementById('ps-rate');
    const psRoom   = document.getElementById('ps-room');
    const psGuests = document.getElementById('ps-guests');

    // Room quick-info elements
    const rqiCard  = document.getElementById('room-quick-info');
    const rqiType  = document.getElementById('rqi-type');
    const rqiFloor = document.getElementById('rqi-floor');
    const rqiPrice = document.getElementById('rqi-price');
    const rqiMax   = document.getElementById('rqi-max');
    const checkoutHint = document.getElementById('checkout-hint');

    // Stepper elements
    const guestInput   = document.getElementById('guest_count');
    const guestMinus   = document.getElementById('guest-minus');
    const guestPlus    = document.getElementById('guest-plus');
    const capacityHint = document.getElementById('guest-capacity-hint');
    const capBarWrap   = document.getElementById('capacity-bar-wrap');
    const capBarFill   = document.getElementById('capacity-bar-fill');
    const capBarLabel  = document.getElementById('capacity-bar-label');

    let currentMax = 1;

    // ── Update guest stepper when room changes ──────────────────
    function updateGuestStepper(maxOccupancy) {
        currentMax = parseInt(maxOccupancy) || 1;
        guestInput.max = currentMax;

        // Clamp current value to new max
        if (parseInt(guestInput.value) > currentMax) {
            guestInput.value = currentMax;
        }
        if (parseInt(guestInput.value) < 1) {
            guestInput.value = 1;
        }

        // Update hint
        capacityHint.innerHTML = `
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Max capacity for this room type: <strong style="color:var(--gold)">${currentMax}</strong> guest${currentMax > 1 ? 's' : ''}
        `;

        updateStepperButtons();
        updateCapacityBar();
    }

    function updateStepperButtons() {
        const val = parseInt(guestInput.value) || 1;
        guestMinus.disabled = val <= 1;
        guestPlus.disabled  = val >= currentMax;
    }

    function updateCapacityBar() {
        const val = parseInt(guestInput.value) || 1;
        const pct = currentMax > 0 ? Math.round((val / currentMax) * 100) : 0;
        capBarWrap.classList.add('visible');
        capBarFill.style.width = pct + '%';
        capBarFill.classList.toggle('full', val >= currentMax);
        const labelEl = capBarLabel;
        labelEl.textContent = val + ' / ' + currentMax;
        labelEl.classList.toggle('at-max', val >= currentMax);
        // update summary
        psGuests.textContent = val + (val === 1 ? ' guest' : ' guests');
    }

    guestMinus.addEventListener('click', () => {
        const val = parseInt(guestInput.value) || 1;
        if (val > 1) { guestInput.value = val - 1; updateStepperButtons(); updateCapacityBar(); updateSummary(); }
    });
    guestPlus.addEventListener('click', () => {
        const val = parseInt(guestInput.value) || 1;
        if (val < currentMax) { guestInput.value = val + 1; updateStepperButtons(); updateCapacityBar(); updateSummary(); }
    });

    // ── Enforce today as the minimum for check-in ───────────────
    const today = new Date();
    today.setHours(0,0,0,0);
    const offset = today.getTimezoneOffset() * 60000;
    const localISOTime = (new Date(today.getTime() - offset)).toISOString().slice(0, -1);
    const todayStr = localISOTime.split('T')[0];
    if (!checkIn.min || checkIn.min >= todayStr) {
        checkIn.min = todayStr;
    }

    // ── When check-in changes, update check-out minimum ─────────
    function onCheckInChange() {
        if (checkIn.value) {
            const ciDate = new Date(checkIn.value + 'T00:00:00');
            const minStr = checkIn.min;
            if (minStr) {
                const minDate = new Date(minStr + 'T00:00:00');
                if (ciDate < minDate) checkIn.value = minStr;
            }

            const minOut = new Date(checkIn.value + 'T00:00:00');
            minOut.setDate(minOut.getDate() + 1);

            // Generate local date string for check_out_date.min to prevent timezone issues
            const outOffset = minOut.getTimezoneOffset() * 60000;
            const outLocalISOTime = (new Date(minOut.getTime() - outOffset)).toISOString().slice(0, -1);
            checkOut.min = outLocalISOTime.split('T')[0];

            const opts = { month: 'short', day: 'numeric', year: 'numeric' };
            checkoutHint.innerHTML = `
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Earliest check-out: ${minOut.toLocaleDateString('en-PH', opts)}
            `;
            if (checkOut.value && checkOut.value <= checkIn.value) checkOut.value = '';
        }
        updateSummary();
    }

    // ── Update price summary ────────────────────────────────────
    function updateSummary() {
        const opt = roomSel.options[roomSel.selectedIndex];
        const basePrice = parseFloat(opt?.dataset.price || 0);
        const roomNum   = opt?.text.split('—')[0]?.trim() || '—';
        const roomType  = opt?.dataset.type || '—';
        const roomFloor = opt?.dataset.floor || '—';
        const maxOcc    = parseInt(opt?.dataset.max || 1);

        if (opt && opt.value) {
            rqiCard.style.display = 'flex';
            rqiType.textContent  = roomType;
            rqiFloor.textContent = 'Floor ' + roomFloor;
            rqiPrice.textContent = '₱ ' + basePrice.toLocaleString('en-PH', {minimumFractionDigits:2});
            rqiMax.textContent   = maxOcc + (maxOcc === 1 ? ' guest' : ' guests');
            updateGuestStepper(maxOcc);
        } else {
            rqiCard.style.display = 'none';
        }

        psRoom.textContent  = opt?.value ? roomNum : '—';
        psRate.textContent  = opt?.value ? '₱ ' + basePrice.toLocaleString('en-PH', {minimumFractionDigits:2}) : '₱ 0.00';
        psGuests.textContent = opt?.value ? (parseInt(guestInput.value) || 1) + ' guest(s)' : '—';

        if (checkIn.value && checkOut.value) {
            const inDate  = new Date(checkIn.value  + 'T00:00:00');
            const outDate = new Date(checkOut.value + 'T00:00:00');
            if (outDate > inDate) {
                const nights = Math.round((outDate - inDate) / 86400000);
                psNights.textContent = nights + (nights === 1 ? ' night' : ' nights');
                preview.textContent  = '₱ ' + (basePrice * nights).toLocaleString('en-PH', {minimumFractionDigits:2});
            } else {
                psNights.textContent = '— nights';
                preview.textContent  = '₱ 0.00';
            }
        } else {
            psNights.textContent = '— nights';
            preview.textContent  = '₱ 0.00';
        }
    }

    // ── Status/Type radio highlight ─────────────────────────────
    document.querySelectorAll('.status-radio-group').forEach(group => {
        group.querySelectorAll('.status-radio-option').forEach(option => {
            option.addEventListener('click', function() {
                group.querySelectorAll('.status-radio-option').forEach(o => o.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });

    checkIn.addEventListener('change', onCheckInChange);
    checkIn.addEventListener('input',  onCheckInChange);
    checkOut.addEventListener('change', updateSummary);
    checkOut.addEventListener('input',  updateSummary);
    roomSel.addEventListener('change',  updateSummary);

    // Run on load (handles edit page pre-filled values)
    onCheckInChange();
    
    // Initialize guest stepper with current room selection
    if (roomSel.value) {
        const opt = roomSel.options[roomSel.selectedIndex];
        const maxOcc = parseInt(opt?.dataset.max || 1);
        updateGuestStepper(maxOcc);
    }
    
    updateSummary();
</script>
