<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>InnKeep</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Playfair+Display:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="page-shell">
    <header class="topbar">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="brand">
            <div class="brand-icon" style="position:relative;background:linear-gradient(135deg,#0D1B2A 0%,#1a1a1a 100%);width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 16px rgba(184,154,46,.2),0 1px 3px rgba(0,0,0,.1),inset 0 1px 0 rgba(255,255,255,.08);border:1px solid rgba(184,154,46,.15);">
                <i class="fa-solid fa-hotel" style="color:#B89A2E;font-size:16px;"></i>
                <div style="position:absolute;top:3px;right:3px;width:12px;height:12px;background:linear-gradient(135deg,#B89A2E,#D4AF37);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:7px;color:#1A1814;border:2px solid #0D1B2A;"><i class="fa-solid fa-crown" style="font-size:7px;"></i></div>
                <div style="position:absolute;bottom:-3px;left:50%;transform:translateX(-50%);width:16px;height:2px;background:linear-gradient(90deg,rgba(184,154,46,.3),transparent);border-radius:2px;"></div>
            </div>
            <div class="brand-text" style="display:flex;flex-direction:column;gap:2px;line-height:1.1;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <span style="font-family:'Playfair Display',serif;font-weight:700;font-size:18px;color:#1A1814;letter-spacing:-.01em;background:linear-gradient(90deg,#1A1814,#8B6914);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">InnKeep</span>
                    <div style="display:flex;align-items:center;gap:6px;">
                        <span style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;background:linear-gradient(135deg,#B89A2E,#8B6914);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Prestige</span>
                        <div style="width:4px;height:4px;background:#B89A2E;border-radius:50%;box-shadow:0 0 6px #B89A2E;"></div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:6px;">
                    <div style="height:2px;background:linear-gradient(90deg,#B89A2E,rgba(184,154,46,.3));border-radius:2px;width:40px;"></div>
                    <span style="font-size:7px;color:#9C9588;letter-spacing:.12em;text-transform:uppercase;">Luxury Suites</span>
                </div>
            </div>
        </a>

        <nav class="nav-links">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-grid-2"></i> Dashboard
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('room-types.index') }}" class="nav-link {{ request()->routeIs('room-types.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i> Room Types
                </a>
                <a href="{{ route('rooms.index') }}" class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-door-open"></i> Rooms
                </a>
                <a href="{{ route('guests.index') }}" class="nav-link {{ request()->routeIs('guests.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i> Guests
                </a>
                <a href="{{ route('bookings.index') }}" class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-check"></i> Bookings
                </a>
                <div class="nav-divider"></div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> Admin
                </a>
            @else
                <a href="{{ route('booking.wizard.welcome') }}" class="nav-link {{ request()->routeIs('booking.wizard.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-plus"></i> Book a Room
                </a>
                <a href="{{ route('bookings.my') }}" class="nav-link {{ request()->routeIs('bookings.my') ? 'active' : '' }}">
                    <i class="fa-solid fa-folder-open"></i> My Bookings
                </a>
            @endif
        </nav>

        <div class="topbar-right">
            <a href="{{ route('profile.edit') }}" class="topbar-user" style="display:flex;align-items:center;gap:10px;text-decoration:none;padding:4px 12px 4px 4px;border-radius:100px;transition:background .15s;">
                <div class="topbar-avatar" style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#B89A2E,#D4AF37);color:#1A1814;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;font-family:'Inter',sans-serif;flex-shrink:0;">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <span class="topbar-username" style="font-size:13px;font-weight:500;color:#1A1814;">{{ auth()->user()->name }}</span>
            </a>
            <form class="logout-form" method="POST" action="{{ route('logout') }}" style="margin-left:4px;">
                @csrf
                <button type="submit" title="Sign out" style="width:34px;height:34px;border-radius:10px;border:1px solid rgba(26,24,20,.08);background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#9C9588;transition:all .15s;">
                    <i class="fa-solid fa-arrow-right-from-bracket" style="font-size:13px;"></i>
                </button>
            </form>
        </div>
    </header>

    <main class="content">
        @include('partials.flash')
        @yield('content')
    </main>
</div>
</body>
</html>
