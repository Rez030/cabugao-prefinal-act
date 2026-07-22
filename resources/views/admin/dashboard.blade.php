@extends('layouts.app')
@section('content')
@php $adminNow = now(); @endphp
<div class="db-page">
    {{-- Hero --}}
    <div class="db-hero">
        <div class="db-hero-content">
            <span class="db-eyebrow">Admin Dashboard</span>
            <h1 class="db-hero-title">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="db-hero-sub">Here's your hotel operations at a glance.</p>
        </div>
        <div class="db-hero-actions">
            <div class="db-live-pill">
                <span class="db-live-dot"></span> Live
            </div>
        </div>
    </div>

    <div class="db-card" style="margin-bottom:18px;">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-clock"></i> Operations Clock</h2>
            <span class="db-badge gold" id="admin-date-badge">{{ $adminNow->format('l, F j, Y') }}</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">
            <div style="padding:18px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.14em;color:var(--text-muted);font-weight:600;margin-bottom:8px;">Current Time</div>
                <div id="admin-live-clock" style="font-family:'JetBrains Mono',monospace;font-size:1.95rem;font-weight:700;color:var(--gold);line-height:1;">{{ $adminNow->format('g:i:s A') }}</div>
                <div style="margin-top:8px;font-size:.85rem;color:var(--text-secondary);">Live hotel operations, updated continuously.</div>
            </div>
            <div style="padding:18px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.14em;color:var(--text-muted);font-weight:600;margin-bottom:8px;">Today Snapshot</div>
                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                    <span class="db-badge">{{ $stats['today_checkins'] }} check-ins</span>
                    <span class="db-badge">{{ $stats['pending_checkins'] }} pending</span>
                    <span class="db-badge">{{ $stats['today_checkouts'] }} check-outs</span>
                </div>
                <div style="margin-top:10px;font-size:.85rem;color:var(--text-secondary);">Keep an eye on arrivals, departures, and room turnover.</div>
            </div>
        </div>
    </div>

    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-signal"></i> Live Operations Snapshot</h2>
            <span class="db-badge">Updated now</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
            <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:var(--text-muted);font-weight:700;margin-bottom:6px;">Active Bookings</div>
                <div style="font-size:1.4rem;font-weight:700;color:var(--text-primary);">{{ $stats['active_bookings'] }}</div>
                <div style="font-size:.84rem;color:var(--text-secondary);">Currently in progress.</div>
            </div>
            <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:var(--text-muted);font-weight:700;margin-bottom:6px;">Pending Check-ins</div>
                <div style="font-size:1.4rem;font-weight:700;color:var(--text-primary);">{{ $stats['pending_checkins'] }}</div>
                <div style="font-size:.84rem;color:var(--text-secondary);">Arrivals expected today.</div>
            </div>
            <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
                <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:var(--text-muted);font-weight:700;margin-bottom:6px;">Monthly Revenue</div>
                <div style="font-size:1.4rem;font-weight:700;color:var(--text-primary);">₱{{ number_format($stats['revenue_month'], 0) }}</div>
                <div style="font-size:.84rem;color:var(--text-secondary);">Revenue accumulated this month.</div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="db-stats">
        <div class="db-stat-card">
            <div class="db-stat-icon gold"><i class="fa-solid fa-door-open"></i></div>
            <div class="db-stat-info">
                <span class="db-stat-num">{{ $stats['available_rooms'] }}</span>
                <span class="db-stat-label">Available Rooms</span>
            </div>
        </div>
        <div class="db-stat-card">
            <div class="db-stat-icon green"><i class="fa-solid fa-calendar-check"></i></div>
            <div class="db-stat-info">
                <span class="db-stat-num">{{ $stats['today_checkins'] }}</span>
                <span class="db-stat-label">Today's Check-ins</span>
            </div>
        </div>
        <div class="db-stat-card">
            <div class="db-stat-icon amber"><i class="fa-solid fa-bed"></i></div>
            <div class="db-stat-info">
                <span class="db-stat-num">{{ $stats['occupied_rooms'] }}</span>
                <span class="db-stat-label">Occupied Rooms</span>
            </div>
        </div>
        <div class="db-stat-card">
            <div class="db-stat-icon purple"><i class="fa-solid fa-sack-dollar"></i></div>
            <div class="db-stat-info">
                <span class="db-stat-num">₱{{ number_format($stats['revenue_month'], 0) }}</span>
                <span class="db-stat-label">Monthly Revenue</span>
            </div>
        </div>
    </div>

    {{-- Occupancy --}}
    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-chart-bar"></i> Occupancy Rate</h2>
            <span class="db-badge gold">{{ $occupancyRate }}%</span>
        </div>
        <div class="db-occ-bar">
            <div class="db-occ-fill" style="width:{{ $occupancyRate }}%"></div>
        </div>
        <div class="db-occ-legend">
            <span><i class="fa-solid fa-circle" style="color:#059669;font-size:.5rem"></i> Available ({{ $stats['available_rooms'] }})</span>
            <span><i class="fa-solid fa-circle" style="color:#B89A2E;font-size:.5rem"></i> Occupied ({{ $stats['occupied_rooms'] }})</span>
        </div>
    </div>

    {{-- Recent Bookings --}}
    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-clock-rotate-left"></i> Recent Bookings</h2>
            <a href="{{ route('admin.bookings.index') }}" class="db-link">View All <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        @if($recentBookings->count() > 0)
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
        @else
        <div class="db-empty">
            <i class="fa-solid fa-calendar-xmark"></i>
            <p>No bookings yet. They'll appear here once guests start reserving.</p>
        </div>
        @endif
    </div>

    {{-- Calendar --}}
    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-calendar-days"></i> Booking Calendar</h2>
            <span class="db-badge">{{ now()->format('F Y') }}</span>
        </div>
        <div id="calendar-container" style="padding:16px;">
            <div id="calendar-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                <button id="prev-month" class="db-btn-sm" style="padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius-md);background:var(--surface);color:var(--text-primary);cursor:pointer;">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <h3 id="calendar-title" style="font-size:1.1rem;font-weight:600;color:var(--text-primary);">{{ now()->format('F Y') }}</h3>
                <button id="next-month" class="db-btn-sm" style="padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius-md);background:var(--surface);color:var(--text-primary);cursor:pointer;">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
            <div id="calendar-grid" style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px;">
                <div class="calendar-day-header" style="text-align:center;padding:8px;font-size:.8rem;font-weight:600;color:var(--text-muted);">Sun</div>
                <div class="calendar-day-header" style="text-align:center;padding:8px;font-size:.8rem;font-weight:600;color:var(--text-muted);">Mon</div>
                <div class="calendar-day-header" style="text-align:center;padding:8px;font-size:.8rem;font-weight:600;color:var(--text-muted);">Tue</div>
                <div class="calendar-day-header" style="text-align:center;padding:8px;font-size:.8rem;font-weight:600;color:var(--text-muted);">Wed</div>
                <div class="calendar-day-header" style="text-align:center;padding:8px;font-size:.8rem;font-weight:600;color:var(--text-muted);">Thu</div>
                <div class="calendar-day-header" style="text-align:center;padding:8px;font-size:.8rem;font-weight:600;color:var(--text-muted);">Fri</div>
                <div class="calendar-day-header" style="text-align:center;padding:8px;font-size:.8rem;font-weight:600;color:var(--text-muted);">Sat</div>
            </div>
            <div id="calendar-days" style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px;margin-top:8px;"></div>
        </div>
    </div>

    {{-- Active Bookings --}}
    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-calendar-check"></i> Active Bookings</h2>
            <span class="db-badge gold">{{ $activeBookings->count() }} Active</span>
        </div>
        @if($activeBookings->count() > 0)
        <div class="db-table-wrap">
            <table class="db-table">
                <thead>
                    <tr>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activeBookings as $booking)
                    <tr>
                        <td>
                            <div style="font-weight:600;color:var(--text-primary);">{{ $booking->guest_name ?? $booking->user->name ?? '—' }}</div>
                            <div style="font-size:.8rem;color:var(--text-secondary);">{{ $booking->guest_count }} guest(s)</div>
                        </td>
                        <td>
                            <div class="db-td-room">
                                <span class="db-td-room-num">{{ $booking->room->room_number ?? '—' }}</span>
                                <span class="db-td-room-type">{{ $booking->room->roomType->name ?? '—' }}</span>
                            </div>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</td>
                        <td><span class="db-status status-{{ $booking->status }}">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</span></td>
                        <td><a href="{{ route('bookings.show', $booking) }}" class="db-link-sm">View</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="db-empty">
            <i class="fa-solid fa-calendar-xmark"></i>
            <p>No active bookings at this time.</p>
        </div>
        @endif
    </div>

    {{-- Quick Actions --}}
    <div class="db-card">
        <div class="db-card-header">
            <h2 class="db-card-title"><i class="fa-solid fa-bolt"></i> Quick Actions</h2>
        </div>
        <div class="db-actions">
            <a href="{{ route('bookings.create') }}" class="db-action">
                <div class="db-action-icon gold"><i class="fa-solid fa-plus"></i></div>
                <span class="db-action-label">New Booking</span>
            </a>
            <a href="{{ route('rooms.create') }}" class="db-action">
                <div class="db-action-icon green"><i class="fa-solid fa-door-open"></i></div>
                <span class="db-action-label">Add Room</span>
            </a>
            <a href="{{ route('room-types.create') }}" class="db-action">
                <div class="db-action-icon blue"><i class="fa-solid fa-layer-group"></i></div>
                <span class="db-action-label">Room Type</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="db-action">
                <div class="db-action-icon purple"><i class="fa-solid fa-users"></i></div>
                <span class="db-action-label">Users</span>
            </a>
            <a href="{{ route('admin.bookings.stats') }}" class="db-action">
                <div class="db-action-icon amber"><i class="fa-solid fa-chart-line"></i></div>
                <span class="db-action-label">Statistics</span>
            </a>
            <a href="{{ route('admin.settings') }}" class="db-action">
                <div class="db-action-icon slate"><i class="fa-solid fa-gear"></i></div>
                <span class="db-action-label">Settings</span>
            </a>
        </div>
    </div>
</div>
<script>
(function(){
    const clock = document.getElementById('admin-live-clock');
    const dateBadge = document.getElementById('admin-date-badge');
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

// Calendar functionality
(function(){
    const bookingsData = @json($activeBookings);
    let currentDate = new Date();
    
    const calendarTitle = document.getElementById('calendar-title');
    const calendarDays = document.getElementById('calendar-days');
    const prevMonthBtn = document.getElementById('prev-month');
    const nextMonthBtn = document.getElementById('next-month');

    function renderCalendar(date) {
        calendarDays.innerHTML = '';
        
        const year = date.getFullYear();
        const month = date.getMonth();
        
        calendarTitle.textContent = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const startDay = firstDay.getDay();
        const totalDays = lastDay.getDate();
        
        // Empty cells for days before the first day of the month
        for (let i = 0; i < startDay; i++) {
            const emptyCell = document.createElement('div');
            emptyCell.style.padding = '12px';
            emptyCell.style.background = 'var(--surface)';
            emptyCell.style.borderRadius = 'var(--radius-md)';
            calendarDays.appendChild(emptyCell);
        }
        
        // Days of the month
        for (let day = 1; day <= totalDays; day++) {
            const dayCell = document.createElement('div');
            dayCell.style.padding = '12px';
            dayCell.style.background = 'var(--surface)';
            dayCell.style.borderRadius = 'var(--radius-md)';
            dayCell.style.textAlign = 'center';
            dayCell.style.fontSize = '0.9rem';
            dayCell.style.fontWeight = '600';
            dayCell.style.color = 'var(--text-primary)';
            dayCell.style.border = '1px solid var(--border)';
            dayCell.style.cursor = 'pointer';
            dayCell.style.transition = 'all 0.2s';
            
            const currentDateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            
            // Check if this day has bookings
            const dayBookings = bookingsData.filter(booking => {
                const checkIn = new Date(booking.check_in_date);
                const checkOut = new Date(booking.check_out_date);
                const cellDate = new Date(currentDateStr);
                return cellDate >= checkIn && cellDate <= checkOut;
            });
            
            if (dayBookings.length > 0) {
                dayCell.style.background = 'rgba(184, 154, 46, 0.2)';
                dayCell.style.borderColor = '#B89A2E';
                dayCell.title = `${dayBookings.length} booking(s)`;
                
                const indicator = document.createElement('div');
                indicator.style.width = '6px';
                indicator.style.height = '6px';
                indicator.style.background = '#B89A2E';
                indicator.style.borderRadius = '50%';
                indicator.style.margin = '4px auto 0';
                dayCell.appendChild(indicator);
            }
            
            // Highlight today
            const today = new Date();
            if (day === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
                dayCell.style.background = 'var(--gold)';
                dayCell.style.color = '#fff';
            }
            
            dayCell.textContent = day;
            calendarDays.appendChild(dayCell);
        }
    }

    prevMonthBtn.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar(currentDate);
    });

    nextMonthBtn.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar(currentDate);
    });

    renderCalendar(currentDate);
})();
</script>
@endsection
