@extends('layouts.app')
@section('content')
@php
$steps = [
    1 => ['label' => 'Dates & Guests', 'active' => false, 'done' => true],
    2 => ['label' => 'Choose Room',     'active' => true,  'done' => false],
    3 => ['label' => 'Your Details',    'active' => false, 'done' => false],
    4 => ['label' => 'Review & Book',   'active' => false, 'done' => false],
];
$checkIn = \Carbon\Carbon::parse($data['check_in_date']);
$checkOut = \Carbon\Carbon::parse($data['check_out_date']);
$nights = max(1, $checkIn->diffInDays($checkOut));
$bookedRoomNumbers = collect($bookedRoomNumbers ?? [])->map(fn ($n) => (string) $n)->all();
@endphp
<div class="wiz-page">
    @include('bookings.wizard._stepper', compact('steps'))

    <div class="wiz-card">
        <div class="wiz-card-hero">
            <p class="wiz-hero-eyebrow">Step 2 of 4</p>
            <h1 class="wiz-hero-title">Choose your room</h1>
            <p class="wiz-hero-sub">
                {{ $checkIn->format('M d') }} – {{ $checkOut->format('M d, Y') }}
                &middot; {{ $nights }} {{ $nights == 1 ? 'night' : 'nights' }}
                &middot; {{ $data['guest_count'] }} {{ $data['guest_count'] == 1 ? 'guest' : 'guests' }}
            </p>
        </div>

        <form method="POST" action="{{ route('booking.wizard.room.store') }}" id="wiz-step2-form">
        @csrf
        <div class="wiz-card-body">

            @if($errors->any())
                <div class="wiz-errors">
                    @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                </div>
            @endif

            @if(($data['type'] ?? 'reserve') === 'walk_in')
            <div class="wiz-walkin-notice">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    <strong>Walk-in Booking</strong>
                    <p>Your booking will be sent for admin approval once confirmed.</p>
                </div>
            </div>
            @endif

            <div class="wiz-field">
                <label class="wiz-label">All Rooms</label>
                @if($rooms->isEmpty())
                    <div style="text-align:center;padding:48px 24px;color:var(--text-muted)">
                        <i class="fa-solid fa-bed" style="font-size:2rem;margin-bottom:12px;display:block;color:var(--text-faint)"></i>
                        <p style="font-size:.92rem;font-weight:600;margin-bottom:4px">No rooms found</p>
                        <p style="font-size:.82rem">Try different dates or check back later.</p>
                    </div>
                @else
                    <div class="wiz-room-grid" id="room-grid">
                        @foreach($rooms->sortBy('room_number') as $room)
                            @php
                                $img = $room->image ? asset('storage/' . $room->image) : null;
                                $price = $room->roomType->base_price ?? 0;
                                $total = $price * $nights;
                                $status = in_array((string) $room->room_number, $bookedRoomNumbers, true)
                                    ? 'booked'
                                    : ($room->status ?? 'available');
                                $isUnavailable = $status !== 'available';
                            @endphp
                            <label class="wiz-room-card {{ $isUnavailable ? 'unavailable' : '' }}" data-room="{{ $room->id }}">
                                <input type="radio" name="room_id" value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'checked' : '' }} {{ $isUnavailable ? 'disabled' : '' }}>
                                @if($img)
                                    <img src="{{ $img }}" alt="Room {{ $room->room_number }}" class="wiz-room-img">
                                @else
                                    <div class="wiz-room-img-placeholder">
                                        <i class="fa-solid fa-bed"></i>
                                    </div>
                                @endif
                                <div class="wiz-room-card-body">
                                    <div class="wiz-room-card-type">{{ $room->roomType->name ?? 'Standard' }}</div>
                                    <div class="wiz-room-card-name">Room {{ $room->room_number }}</div>
                                    <div class="wiz-room-card-status {{ $status === 'available' ? 'status-available' : 'status-booked' }}">
                                        {{ ucfirst($status) }}
                                    </div>
                                    <div class="wiz-room-card-meta">
                                        <span class="wiz-room-card-meta-item">
                                            <i class="fa-solid fa-layer-group"></i> Floor {{ $room->floor }}
                                        </span>
                                        <span class="wiz-room-card-meta-item">
                                            <i class="fa-solid fa-user-group"></i> {{ $room->roomType->max_occupancy ?? 1 }} guests
                                        </span>
                                    </div>
                                    <div class="wiz-room-card-price">
                                        <span class="amt">₱{{ number_format($price, 0) }}</span>
                                        <span class="per">/night</span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
        <div class="wiz-card-footer">
            <button type="submit" class="wiz-btn-primary" id="step2-btn" disabled>
                CONTINUE TO DETAILS
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="13 17 18 12 13 7"/><line x1="6" y1="12" x2="18" y2="12"/></svg>
            </button>
            <p class="wiz-back-link"><a href="{{ route('booking.wizard.welcome') }}">← Back to dates</a></p>
        </div>
        </form>
    </div>
</div>
@include('bookings.wizard._styles')
<script>
(function(){
    const cards = document.querySelectorAll('.wiz-room-card');
    const btn = document.getElementById('step2-btn');

                        cards.forEach(card=>{
        card.addEventListener('click',()=>{
            if (card.classList.contains('unavailable')) return;
            cards.forEach(c=>c.classList.remove('selected'));
            card.classList.add('selected');
            card.querySelector('input').checked = true;
            btn.disabled = false;
        });
    });

    document.querySelectorAll('input[name="room_id"]:checked').forEach(()=>{
        btn.disabled = false;
        document.querySelector('.wiz-room-card input:checked')?.closest('.wiz-room-card')?.classList.add('selected');
    });
})();
</script>
@endsection
