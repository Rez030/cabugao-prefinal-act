@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="db-hero">
        <div>
            <span class="eyebrow">Admin</span>
            <h1 class="db-hero-h1">Rooms Management</h1>
            <p class="db-hero-sub">Manage your hotel rooms and availability.</p>
        </div>
        <a href="{{ route('rooms.create') }}" class="button">
            <i class="fa-solid fa-plus"></i> Add Room
        </a>
    </div>

    <div style="margin-bottom:18px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
        <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
            <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:var(--text-muted);font-weight:700;margin-bottom:8px;">Quick Status</div>
            <div style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin-bottom:4px;">Rooms update live</div>
            <div style="font-size:.85rem;color:var(--text-secondary);">Booked rooms are marked from active reservations.</div>
        </div>
        <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);">
            <div style="font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:var(--text-muted);font-weight:700;margin-bottom:8px;">Inventory Tip</div>
            <div style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin-bottom:4px;">Keep maintenance clean</div>
            <div style="font-size:.85rem;color:var(--text-secondary);">Mark maintenance rooms so the availability math stays accurate.</div>
        </div>
    </div>

    @if($rooms->count() > 0)
        <div class="rooms-grid">
            @foreach($rooms as $room)
            @php
                $isBooked = in_array($room->id, $activeBookingRoomIds ?? [], true);
                $effectiveStatus = $isBooked ? 'occupied' : $room->status;
            @endphp
            <div class="room-card">
                <div class="room-photo">
                    @if($room->image)
                        <img src="{{ asset('storage/' . $room->image) }}" alt="Room {{ $room->room_number }}">
                    @else
                        <div class="room-photo-fallback fallback-default">
                            <i class="fa-solid fa-bed"></i>
                        </div>
                    @endif
                    <div class="room-photo-overlay"></div>
                    <div class="room-photo-badge">
                        <span class="room-status-dot"></span>
                        {{ ucfirst($effectiveStatus) }}
                    </div>
                </div>
                <div class="room-body">
                    <div class="room-type-tag">
                        <i class="fa-solid fa-layer-group"></i>
                        {{ $room->roomType->name ?? 'Unknown' }}
                    </div>
                    <div class="room-name">Room {{ $room->room_number }}</div>
                    <div class="room-desc">Floor {{ $room->floor }} • Max {{ $room->roomType->max_occupancy ?? 1 }} guests</div>
                    <div class="room-footer">
                        <div class="room-cap">
                            <i class="fa-solid fa-users"></i>
                            {{ $room->roomType->max_occupancy ?? 1 }} guests
                        </div>
                        <div>
                            <a href="{{ route('rooms.edit', $room) }}" class="btn-book" style="padding: 8px 16px; font-size: 0.8rem;">Edit</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="db-empty">
            <i class="fa-solid fa-door-open empty-state-icon"></i>
            <h3>No rooms found</h3>
            <p>Add rooms to start managing your hotel inventory.</p>
            <a href="{{ route('rooms.create') }}" class="button" style="margin-top: 16px;">Add Room</a>
        </div>
    @endif
</div>

<style>
.admin-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 24px;
}
.rooms-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}
.room-card {
    background: var(--bg-primary);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}
.room-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}
.room-photo {
    position: relative;
    height: 180px;
    overflow: hidden;
    background: var(--bg-tertiary);
}
.room-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.room-photo-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: var(--text-muted);
}
.fallback-default {
    background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 60%, #a5b4fc 100%);
}
.room-photo-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, transparent 50%, rgba(15,23,42,.7) 100%);
}
.room-photo-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,.95);
    border: 1px solid var(--border);
    border-radius: 100px;
    padding: 4px 12px;
    font-size: .7rem;
    font-weight: 600;
    color: var(--success);
}
.room-status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--success);
}
.room-body {
    padding: 20px;
}
.room-type-tag {
    font-size: .7rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--primary);
    font-weight: 700;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.room-name {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
}
.room-desc {
    font-size: .85rem;
    color: var(--text-secondary);
    margin-bottom: 16px;
}
.room-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 16px;
    border-top: 1px solid var(--border);
}
.room-cap {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: .8rem;
    color: var(--text-secondary);
}
.btn-book {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: var(--primary);
    color: white;
    border-radius: var(--radius);
    font-size: .875rem;
    font-weight: 600;
    text-decoration: none;
    box-shadow: var(--shadow);
    transition: var(--transition);
}
.btn-book:hover {
    background: var(--primary-dark);
    box-shadow: var(--shadow-md);
}
</style>
@endsection
