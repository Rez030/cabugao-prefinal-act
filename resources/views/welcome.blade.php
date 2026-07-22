<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnKeep — Your Hotel Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #FAFAF8; color: #1A1814; min-height: 100vh; -webkit-font-smoothing: antialiased; }

        .wrap { max-width: 680px; margin: 0 auto; padding: 80px 32px 32px; text-align: center; position: relative; }

        .icon { width: 72px; height: 72px; border-radius: 16px; background: linear-gradient(135deg, #B89A2E, #8B6914); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.8rem; margin: 0 auto 24px; position: relative; z-index: 1; }
        h1 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: #1A1814; margin-bottom: 12px; position: relative; z-index: 1; }
        p { font-size: 1rem; color: #57534E; line-height: 1.6; margin-bottom: 32px; position: relative; z-index: 1; }

        .cards { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 32px; position: relative; z-index: 1; }
        .card { display: flex; flex-direction: column; align-items: center; gap: 12px; padding: 32px 20px; background: #fff; border: 1px solid #EDEBE6; border-radius: 12px; text-decoration: none; transition: .25s ease; position: relative; overflow: hidden; }
        .card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, transparent, #B89A2E, transparent); opacity: 0; transition: opacity .3s; }
        .card:hover { border-color: #B89A2E; box-shadow: 0 8px 30px rgba(184,154,46,.12); transform: translateY(-3px); }
        .card:hover::after { opacity: 1; }
        .card-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: .25s; }
        .card:hover .card-icon { transform: scale(1.08); }
        .card-title { font-size: .95rem; font-weight: 600; color: #1A1814; }
        .card-sub { font-size: .8rem; color: #9C9588; }

        .back { font-size: .85rem; color: #9C9588; text-decoration: none; transition: .2s; position: relative; z-index: 1; }
        .back:hover { color: #B89A2E; }

        .abs-orb { position: absolute; border-radius: 50%; pointer-events: none; z-index: 0; }
        .abs-orb-1 { top: -60px; right: -80px; width: 260px; height: 260px; background: radial-gradient(circle, rgba(184,154,46,.06) 0%, transparent 70%); }
        .abs-orb-2 { bottom: 40px; left: -100px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(37,99,235,.04) 0%, transparent 70%); }
        .abs-ring { top: 30%; left: -40px; width: 80px; height: 80px; border: 1px solid rgba(184,154,46,.1); }
        .abs-ring-2 { bottom: 20%; right: -20px; width: 60px; height: 60px; border: 1px solid rgba(184,154,46,.08); }
        .abs-line { position: absolute; top: 45%; left: 0; right: 0; height: 1px; background: linear-gradient(90deg, transparent, rgba(184,154,46,.08), transparent); z-index: 0; pointer-events: none; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="abs-orb abs-orb-1"></div>
        <div class="abs-orb abs-orb-2"></div>
        <div class="abs-orb abs-ring"></div>
        <div class="abs-orb abs-ring-2"></div>
        <div class="abs-line"></div>

        <div class="icon"><i class="fa-solid fa-hotel"></i></div>
        <h1>InnKeep Hotel</h1>
        <p>Manage your reservations and explore our rooms. Choose where you'd like to go.</p>

        <div class="cards">
            <a href="{{ route('guest.explore') }}" class="card">
                <div class="card-icon" style="background:rgba(184,154,46,.08);color:#B89A2E"><i class="fa-solid fa-bed"></i></div>
                <div class="card-title">Browse Rooms</div>
                <div class="card-sub">View all available rooms</div>
            </a>
            <a href="{{ route('dashboard') }}" class="card">
                <div class="card-icon" style="background:rgba(13,27,42,.06);color:var(--navy,#0D1B2A)"><i class="fa-solid fa-gauge-high"></i></div>
                <div class="card-title">Dashboard</div>
                <div class="card-sub">Overview & stats</div>
            </a>
            <a href="{{ route('booking.wizard.welcome') }}" class="card">
                <div class="card-icon" style="background:rgba(5,150,105,.06);color:#059669"><i class="fa-solid fa-calendar-plus"></i></div>
                <div class="card-title">Book a Room</div>
                <div class="card-sub">4-step reservation</div>
            </a>
            <a href="{{ route('profile.edit') }}" class="card">
                <div class="card-icon" style="background:rgba(139,92,246,.06);color:#8B5CF6"><i class="fa-solid fa-user-circle"></i></div>
                <div class="card-title">My Profile</div>
                <div class="card-sub">Manage account</div>
            </a>
        </div>

        <a href="{{ route('guest.explore') }}" class="back"><i class="fa-solid fa-arrow-left"></i> Back to Home</a>
    </div>
</body>
</html>
