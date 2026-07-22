@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="db-hero">
        <div>
            <span class="eyebrow">Admin</span>
            <h1 class="db-hero-h1">Bookings Management</h1>
            <p class="db-hero-sub">View and manage all hotel bookings.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="button">
            <i class="fa-solid fa-plus"></i> New Booking
        </a>
    </div>

    @if($bookings->count() > 0)
        <div class="db-bookings-list">
            @foreach($bookings as $booking)
            <div class="db-booking-row">
                <div class="db-booking-room">
                    <div class="db-booking-room-icon">
                        <i class="fa-solid fa-bed"></i>
                    </div>
                    <div>
                        <div class="db-booking-room-num">{{ $booking->room_number }}</div>
                        <div class="db-booking-type">{{ $booking->room_type }}</div>
                    </div>
                </div>
                <div class="db-booking-dates">
                    <i class="fa-regular fa-calendar"></i>
                    {{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}
                </div>
                <div class="db-booking-guests">
                    <i class="fa-solid fa-user"></i>
                    {{ $booking->guest_count }}
                </div>
                <div class="db-booking-price mono">₱{{ number_format($booking->total_price, 0) }}</div>
                <div>
                    <span class="status-badge status-{{ $booking->status }}">{{ str_replace('_', ' ', $booking->status) }}</span>
                    <span class="bk-type-badge {{ $booking->type === 'walk_in' ? 'bk-type-walkin' : 'bk-type-reserve' }}">{{ $booking->type === 'walk_in' ? 'Walk-in' : 'Reserve' }}</span>
                </div>
                <div class="db-booking-actions">
                    @if(in_array($booking->status, ['reserved', 'pending']))
                        <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" style="display:inline" onsubmit="return confirm('Approve this booking?')">
                            @csrf
                            <button type="submit" class="db-action-btn db-approve" title="Approve">
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" style="display:inline" onsubmit="return confirm('Reject this booking?')">
                            @csrf
                            <button type="submit" class="db-action-btn db-reject" title="Reject">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </form>
                    @elseif($booking->status === 'confirmed')
                        <form method="POST" action="{{ route('admin.bookings.check-in', $booking) }}" style="display:inline" onsubmit="return confirm('Check in this guest?')">
                            @csrf
                            <button type="submit" class="db-action-btn" title="Check In" style="color:#059669">
                                <i class="fa-solid fa-right-to-bracket"></i>
                            </button>
                        </form>
                    @elseif($booking->status === 'checked_in')
                        <form method="POST" action="{{ route('admin.bookings.check-out', $booking) }}" style="display:inline" onsubmit="return confirm('Check out this guest?')">
                            @csrf
                            <button type="submit" class="db-action-btn db-checkout" title="Check Out">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('bookings.show', $booking) }}" class="db-booking-link">View</a>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="db-empty">
            <i class="fa-solid fa-calendar-xmark empty-state-icon"></i>
            <h3>No bookings found</h3>
            <p>Start by creating a new booking.</p>
            <a href="{{ route('bookings.create') }}" class="button" style="margin-top: 16px;">Create Booking</a>
        </div>
    @endif
</div>

<style>
.admin-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 24px;
}
.db-booking-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}
.db-action-btn {
    width: 32px;
    height: 32px;
    border-radius: var(--radius-sm);
    border: 1px solid var(--border);
    background: var(--bg-primary);
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
    font-size: 0.8rem;
}
.db-action-btn:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}
.db-approve:hover {
    background: var(--success);
    border-color: var(--success);
    color: white;
}
.db-reject:hover {
    background: var(--danger);
    border-color: var(--danger);
    color: white;
}
.db-checkout:hover {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}
.bk-type-badge {
    display: inline-block;
    font-size: .62rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    padding: 2px 8px;
    border-radius: var(--radius-full);
    margin-left: 6px;
    vertical-align: middle;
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
</style>
@endsection
