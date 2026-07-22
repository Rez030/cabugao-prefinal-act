@extends('layouts.app')
@section('content')
@php $currentNow = now(); @endphp
<div class="db-page">
    {{-- Hero --}}
    <div class="db-hero-banner" style="background:var(--surface);border:1px solid var(--border);">
        <div class="db-hero-content">
            <span class="db-eyebrow">Guest Dashboard</span>
            <h1 class="db-hero-title" style="color:var(--text-primary)">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="db-hero-sub" style="color:var(--text-secondary)">Ready for another stay? Here's your overview.</p>
        </div>
        <div class="db-hero-actions">
            <a href="{{ route('booking.wizard.welcome') }}" class="db-btn-primary">
                <i class="fa-solid fa-plus"></i> New Booking
            </a>
        </div>
    </div>

    {{-- Live Clock --}}
    <div class="db-card" style="margin-top:16px;">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-clock"></i> Live Time</h2>
            <span class="db-badge" id="live-date-badge">{{ $currentNow->format('l, F j, Y') }}</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;">
            <div style="padding:18px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.14em;color:var(--text-muted);font-weight:600;margin-bottom:8px;">Current Time</div>
                <div id="live-clock" style="font-family:'JetBrains Mono',monospace;font-size:2rem;font-weight:700;color:var(--gold);line-height:1;">{{ $currentNow->format('g:i:s A') }}</div>
                <div style="margin-top:8px;font-size:.85rem;color:var(--text-secondary);">Updated in real time</div>
            </div>
            <div style="padding:18px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.14em;color:var(--text-muted);font-weight:600;margin-bottom:8px;">Today at a Glance</div>
                <ul style="padding-left:18px;color:var(--text-secondary);font-size:.85rem;line-height:1.7;">
                    <li>Check your booking history before planning your next stay.</li>
                    <li>Use the booking wizard for the fastest room selection.</li>
                    <li>Save receipts for quick reference at check-in.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-signal"></i> Live Snapshot</h2>
            <span class="db-badge gold">Updated now</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
            <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:var(--text-muted);font-weight:700;margin-bottom:6px;">Active</div>
                <div style="font-size:1.4rem;font-weight:700;color:var(--text-primary);">{{ $activeBookings }}</div>
                <div style="font-size:.84rem;color:var(--text-secondary);">Bookings currently in progress.</div>
            </div>
            <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:var(--text-muted);font-weight:700;margin-bottom:6px;">Upcoming</div>
                <div style="font-size:1.4rem;font-weight:700;color:var(--text-primary);">{{ $upcomingBookings }}</div>
                <div style="font-size:.84rem;color:var(--text-secondary);">Stays queued for future dates.</div>
            </div>
            <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:var(--text-muted);font-weight:700;margin-bottom:6px;">Last Room</div>
                <div style="font-size:1.4rem;font-weight:700;color:var(--text-primary);">{{ $lastBooking ? $lastBooking->room_number : '—' }}</div>
                <div style="font-size:.84rem;color:var(--text-secondary);">Most recent booking reference.</div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="db-stats">
        <div class="db-stat-card">
            <div class="db-stat-icon gold"><i class="fa-solid fa-door-open"></i></div>
            <div class="db-stat-info">
                <span class="db-stat-num">{{ $availableRooms }}</span>
                <span class="db-stat-label">Available Rooms</span>
            </div>
        </div>
        <div class="db-stat-card">
            <div class="db-stat-icon green"><i class="fa-solid fa-calendar-check"></i></div>
            <div class="db-stat-info">
                <span class="db-stat-num">{{ $todayBookings }}</span>
                <span class="db-stat-label">Today's Bookings</span>
            </div>
        </div>
        <div class="db-stat-card">
            <div class="db-stat-icon amber"><i class="fa-solid fa-bed"></i></div>
            <div class="db-stat-info">
                <span class="db-stat-num">{{ $occupiedRooms }}</span>
                <span class="db-stat-label">Occupied</span>
            </div>
        </div>
        <div class="db-stat-card">
            <div class="db-stat-icon purple"><i class="fa-solid fa-sack-dollar"></i></div>
            <div class="db-stat-info">
                <span class="db-stat-num">₱{{ number_format($totalRevenue, 0) }}</span>
                <span class="db-stat-label">Total Revenue</span>
            </div>
        </div>
    </div>

    {{-- Occupancy --}}
    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-chart-bar"></i> Occupancy Overview</h2>
            <span class="db-badge gold">{{ $occupancyRate }}%</span>
        </div>
        <div class="db-occ-bar">
            <div class="db-occ-fill" style="width:{{ $occupancyRate }}%"></div>
        </div>
        <div class="db-occ-legend">
            <span><i class="fa-solid fa-circle" style="color:#059669;font-size:.5rem"></i> Available ({{ $availableRooms }})</span>
            <span><i class="fa-solid fa-circle" style="color:#B89A2E;font-size:.5rem"></i> Occupied ({{ $occupiedRooms }})</span>
        </div>
    </div>

    {{-- Stay Snapshot --}}
    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-map-location-dot"></i> Stay Snapshot</h2>
            <span class="db-badge">Quick glance</span>
        </div>
        <div class="db-stats" style="grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;">
            <div class="db-stat-card" style="padding:16px;min-height:auto;">
                <div class="db-stat-info">
                    <span class="db-stat-num">{{ $activeBookings }}</span>
                    <span class="db-stat-label">Active Bookings</span>
                </div>
            </div>
            <div class="db-stat-card" style="padding:16px;min-height:auto;">
                <div class="db-stat-info">
                    <span class="db-stat-num">{{ $upcomingBookings }}</span>
                    <span class="db-stat-label">Upcoming Stays</span>
                </div>
            </div>
            <div class="db-stat-card" style="padding:16px;min-height:auto;">
                <div class="db-stat-info">
                    <span class="db-stat-num">{{ $completedBookings }}</span>
                    <span class="db-stat-label">Completed Visits</span>
                </div>
            </div>
            <div class="db-stat-card" style="padding:16px;min-height:auto;">
                <div class="db-stat-info">
                    <span class="db-stat-num">{{ $lastBooking ? $lastBooking->room->room_number : '—' }}</span>
                    <span class="db-stat-label">Last Room</span>
                </div>
            </div>
        </div>
        <div style="margin-top:18px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
            <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.14em;color:var(--text-muted);font-weight:600;margin-bottom:8px;">Last Booking</div>
                <div style="font-weight:600;color:var(--text-primary);margin-bottom:4px;">{{ $lastBooking ? 'Room ' . $lastBooking->room_number : 'No bookings yet' }}</div>
                <div style="font-size:.85rem;color:var(--text-secondary);">
                    {{ $lastBooking ? $lastBooking->check_in_date->format('M d, Y') . ' - ' . $lastBooking->check_out_date->format('M d, Y') : 'Book your next stay to see it here.' }}
                </div>
            </div>
            <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.14em;color:var(--text-muted);font-weight:600;margin-bottom:8px;">Guest Tips</div>
                <ul style="padding-left:18px;color:var(--text-secondary);font-size:.85rem;line-height:1.6;">
                    <li>Check in after 2:00 PM for the smoothest arrival.</li>
                    <li>Save your booking receipt for faster verification.</li>
                    <li>Use the booking wizard to compare rooms before choosing.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Recent Bookings --}}
    @if(auth()->user()->isAdmin() && $recentBookings->count() > 0)
    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-clock-rotate-left"></i> Recent Bookings</h2>
            <a href="{{ route('bookings.index') }}" class="db-link">View All <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="db-table-wrap">
            <table class="db-table">
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Dates</th>
                        <th>Guests</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentBookings as $booking)
                    <tr>
                        <td>
                            <div class="db-td-room">
                                <span class="db-td-room-num">{{ $booking->room->room_number ?? '—' }}</span>
                                <span class="db-td-room-type">{{ $booking->room->roomType->name ?? '—' }}</span>
                            </div>
                        </td>
                        <td class="db-td-dates">
                            {{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d') }} – {{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d') }}
                        </td>
                        <td><i class="fa-solid fa-user" style="color:var(--text-faint);margin-right:4px"></i>{{ $booking->guest_count }}</td>
                        <td class="db-td-price">₱{{ number_format($booking->total_price, 0) }}</td>
                        <td><span class="db-status status-{{ $booking->status }}">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</span></td>
                        <td><a href="{{ route('bookings.show', $booking) }}" class="db-link-sm">View</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Quick Actions --}}
    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-bolt"></i> Quick Actions</h2>
        </div>
        <div class="db-actions">
            <a href="{{ route('booking.wizard.welcome') }}" class="db-action">
                <div class="db-action-icon gold"><i class="fa-solid fa-calendar-plus"></i></div>
                <span class="db-action-label">Book a Room</span>
            </a>
            <a href="{{ route('bookings.my') }}" class="db-action">
                <div class="db-action-icon green"><i class="fa-solid fa-folder-open"></i></div>
                <span class="db-action-label">My Bookings</span>
            </a>
            <a href="{{ route('guest.explore') }}" class="db-action">
                <div class="db-action-icon blue"><i class="fa-solid fa-hotel"></i></div>
                <span class="db-action-label">Explore Rooms</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="db-action">
                <div class="db-action-icon purple"><i class="fa-solid fa-user-gear"></i></div>
                <span class="db-action-label">Profile</span>
            </a>
        </div>
    </div>
</div>
<script>
(function(){
    const clock = document.getElementById('live-clock');
    const dateBadge = document.getElementById('live-date-badge');
    if (!clock || !dateBadge) return;

    const dateFmt = new Intl.DateTimeFormat('en-PH', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });

    function pad(n) { return String(n).padStart(2, '0'); }

    function tick() {
        const now = new Date();
        let hours = now.getHours();
        const mins = pad(now.getMinutes());
        const secs = pad(now.getSeconds());
        const ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12 || 12;
        clock.textContent = `${hours}:${mins}:${secs} ${ampm}`;
        dateBadge.textContent = dateFmt.format(now);
    }

    tick();
    setInterval(tick, 1000);
})();
</script>
@endsection
