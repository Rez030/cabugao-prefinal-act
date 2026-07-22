<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>InnKeep — {{ $title ?? 'Auth' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Playfair+Display:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 15px; -webkit-font-smoothing: antialiased; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; background: #FAFAF8; }

        .auth-split { display: flex; width: 100%; min-height: 100vh; }

        /* Left visual panel */
        .visual-panel {
            flex: 1;
            background: linear-gradient(135deg, rgba(26,24,20,.88) 0%, rgba(40,36,28,.82) 60%, rgba(50,44,34,.78) 100%),
                        url('https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=1200&q=80') center/cover no-repeat;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 48px; position: relative; overflow: hidden; text-align: center;
        }
        .visual-panel::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(circle at 30% 40%, rgba(184,154,46,.14) 0%, transparent 60%),
                        radial-gradient(circle at 70% 70%, rgba(184,154,46,.06) 0%, transparent 50%);
        }
        .visual-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 16px; border-radius: 999px;
            background: rgba(184,154,46,.12); border: 1px solid rgba(184,154,46,.25);
            font-size: .72rem; color: #d4be5a; font-weight: 600;
            text-transform: uppercase; letter-spacing: .12em;
            margin-bottom: 32px; position: relative;
        }
        .visual-badge-dot { width: 6px; height: 6px; border-radius: 50%; background: #d4be5a; }
        .visual-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 3vw, 2.4rem);
            color: #F5F1EB; line-height: 1.2; font-weight: 700;
            margin-bottom: 16px; position: relative;
        }
        .visual-title em { color: #d4be5a; font-style: italic; }
        .visual-sub {
            font-size: .95rem; color: rgba(245,241,237,.5);
            line-height: 1.6; max-width: 360px; position: relative;
        }
        .visual-stats { display: flex; gap: 32px; margin-top: 48px; position: relative; }
        .stat-pill { text-align: center; }
        .stat-pill strong {
            display: block; font-family: 'Playfair Display', serif;
            font-size: 1.6rem; color: #d4be5a; font-weight: 700;
        }
        .stat-pill span {
            font-size: .72rem; color: rgba(245,241,237,.4);
            text-transform: uppercase; letter-spacing: .1em;
        }

        .visual-ribbon {
            width: 100%;
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            position: relative;
        }
        .visual-ribbon-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 12px;
            background: rgba(255,255,255,.045);
            border: 1px solid rgba(184,154,46,.10);
            color: rgba(245,241,237,.72);
            font-size: .73rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            min-height: 42px;
        }
        .visual-ribbon-item i { color: #d4be5a; }

        /* Right form panel */
        .form-panel {
            flex: 1; max-width: 520px; display: flex; flex-direction: column;
            justify-content: center; padding: 48px 56px;
            background: linear-gradient(180deg, rgba(255,255,255,.95), rgba(250,250,248,.98));
            position: relative;
        }
        .form-panel::before {
            content: ''; position: absolute; inset: 18px;
            border: 1px solid rgba(184,154,46,.08); border-radius: 18px;
            pointer-events: none;
        }
        .brand-link {
            display: inline-flex; align-items: center; gap: 10px;
            text-decoration: none; margin-bottom: 36px;
        }
        .brand-icon {
            width: 36px; height: 36px; border-radius: 8px;
            background: linear-gradient(135deg, #1A1814, #2A2520);
            display: flex; align-items: center; justify-content: center;
            color: #B89A2E; font-size: .9rem;
            box-shadow: 0 2px 12px rgba(184,154,46,.25), inset 0 1px 0 rgba(255,255,255,.06);
            flex-shrink: 0;
        }
        .brand-text {
            font-family: 'Playfair Display', serif; font-weight: 700;
            font-size: 1.15rem; color: #1A1814; letter-spacing: -.01em;
        }

        .form-eyebrow {
            font-size: .7rem; text-transform: uppercase; letter-spacing: .16em;
            color: #B89A2E; font-weight: 600; margin-bottom: 8px;
        }
        .form-heading {
            font-family: 'Playfair Display', serif; font-size: 1.6rem;
            color: #1A1814; margin-bottom: 8px;
        }
        .form-subheading { font-size: .9rem; color: #9C9588; margin-bottom: 28px; line-height: 1.5; }

        .sep { border: none; border-top: 1px solid #EDEBE6; margin: 20px 0; }

        .flash-error {
            background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B;
            padding: 12px 16px; border-radius: 8px; font-size: .85rem; margin-bottom: 20px;
        }
        .flash-status {
            background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46;
            padding: 12px 16px; border-radius: 8px; font-size: .85rem; margin-bottom: 20px;
        }

        .field-group { margin-bottom: 18px; }
        .field { position: relative; }
        .field-label {
            display: flex; align-items: center; gap: 6px;
            font-size: .70rem; text-transform: uppercase; letter-spacing: .14em;
            color: #9C9588; font-weight: 600; margin-bottom: 6px;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: #B8B2A8; pointer-events: none; display: flex;
        }
        .input-wrap input {
            width: 100%; padding: 12px 14px 12px 42px;
            background: #FFFFFF; border: 1px solid #E5E0D8; border-radius: 6px;
            color: #1A1814; font-family: 'Inter', sans-serif; font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .input-wrap input:focus {
            outline: none; border-color: #B89A2E;
            box-shadow: 0 0 0 3px rgba(184,154,46,.12);
        }
        .input-wrap input::placeholder { color: #D4CFC8; }
        .input-eye-btn {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; color: #B8B2A8;
            display: flex; padding: 4px; transition: color .2s;
        }
        .input-eye-btn:hover { color: #9C9588; }
        .error-small { font-size: .78rem; color: #DC2626; margin-top: 4px; display: block; }

        .remember-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px; font-size: .82rem;
        }
        .remember-row label { display: flex; align-items: center; gap: 8px; color: #57534E; cursor: pointer; }
        .remember-row input[type="checkbox"] { accent-color: #B89A2E; }
        .forgot-link { color: #B89A2E; text-decoration: none; font-weight: 500; }
        .forgot-link:hover { text-decoration: underline; }

        .submit-btn {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #B89A2E, #8B6914);
            color: #fff; border: none; border-radius: 8px;
            font-family: 'Inter', sans-serif; font-size: .88rem;
            font-weight: 700; letter-spacing: .06em;
            cursor: pointer; transition: all .25s ease; text-transform: uppercase;
        }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(184,154,46,.3); }
        .submit-btn:active { transform: translateY(0); }
        .submit-btn-outline {
            width: 100%; padding: 14px; background: transparent;
            color: #9C9588; border: 1px solid #E5E0D8; border-radius: 8px;
            font-family: 'Inter', sans-serif; font-size: .85rem;
            font-weight: 600; cursor: pointer; transition: all .2s;
            text-decoration: none; display: block; text-align: center;
        }
        .submit-btn-outline:hover { border-color: #B89A2E; color: #B89A2E; }

        .icon-circle {
            width: 64px; height: 64px; border-radius: 50%;
            background: #FEF9E7; border: 2px solid rgba(184,154,46,.25);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
        }
        .icon-circle svg { width: 32px; height: 32px; color: #B89A2E; }

        .otp-input {
            padding: 14px !important; padding-left: 14px !important;
            font-family: 'JetBrains Mono', monospace !important;
            font-size: 1.5rem !important; letter-spacing: .5em !important;
            text-align: center !important;
        }

        .cred-hint {
            background: rgba(184,154,46,.06); border: 1px solid rgba(184,154,46,.15);
            border-radius: 8px; padding: 12px 16px; margin-top: 20px;
            font-size: .78rem; color: #9C9588; line-height: 1.6;
        }
        .cred-hint strong { color: #B89A2E; }

        .form-footer { text-align: center; margin-top: 24px; font-size: .85rem; color: #9C9588; }
        .form-footer a { color: #B89A2E; text-decoration: none; font-weight: 600; }
        .form-footer a:hover { text-decoration: underline; }

        @media (max-width: 768px) {
            .auth-split { flex-direction: column; }
            .visual-panel { min-height: 200px; padding: 32px 24px; }
            .visual-stats { gap: 20px; }
            .form-panel { max-width: 100%; padding: 32px 24px; }
        }
        @media (max-width: 600px) {
            .visual-panel { display: none; }
        }

    </style>
</head>
<body>
<div class="auth-split">
    <!-- Left visual panel -->
    <div class="visual-panel">
        <div class="visual-badge">
            <span class="visual-badge-dot"></span>
            {{ $badge ?? 'InnKeep' }}
        </div>
        <h1 class="visual-title">{!! $visualTitle ?? 'Where <em>luxury</em><br>meets precision' !!}</h1>
        <p class="visual-sub">{{ $visualSub ?? 'Manage reservations, guests, and rooms with elegance and efficiency.' }}</p>
        <div class="visual-stats">
            <div class="stat-pill"><strong>24/7</strong><span>Monitoring</span></div>
            <div class="stat-pill"><strong>100%</strong><span>Uptime</span></div>
            <div class="stat-pill"><strong>5&#9733;</strong><span>Experience</span></div>
        </div>
        <div class="visual-ribbon" aria-hidden="true">
            <span class="visual-ribbon-item"><i class="fa-solid fa-sparkles"></i> Fast login flow</span>
            <span class="visual-ribbon-item"><i class="fa-solid fa-shield-halved"></i> Secure account access</span>
            <span class="visual-ribbon-item"><i class="fa-solid fa-envelopes-bulk"></i> Email verification</span>
            <span class="visual-ribbon-item"><i class="fa-solid fa-bell-concierge"></i> Concierge-ready service</span>
        </div>
    </div>

    <!-- Right form panel -->
    <div class="form-panel">
        <a href="/" class="brand-link">
            <div class="brand-icon" style="position:relative;background:linear-gradient(135deg,#1A1814,#2A2520);box-shadow:0 2px 12px rgba(184,154,46,.25),inset 0 1px 0 rgba(255,255,255,.06);"><i class="fa-solid fa-hotel" style="color:#B89A2E;"></i><div style="position:absolute;top:-2px;right:-2px;width:10px;height:10px;background:linear-gradient(135deg,#B89A2E,#D4AF37);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:5px;color:#1A1814;border:2px solid #FAFAF8;"><i class="fa-solid fa-crown" style="font-size:5px;"></i></div></div>
            <div style="display:flex;flex-direction:column;gap:1px;line-height:1.2;">
                <span class="brand-text">InnKeep</span>
                <div style="display:flex;align-items:center;gap:4px;"><div style="height:2px;background:linear-gradient(90deg,#B89A2E,transparent);border-radius:2px;max-width:40px;"></div><span style="font-size:8px;color:#B89A2E;letter-spacing:.04em;">&#9670;</span></div>
            </div>
        </a>

        <p class="form-eyebrow">{{ $heading ?? 'Welcome' }}</p>
        <h1 class="form-heading">{{ $subheading ?? 'Sign in to your account' }}</h1>
        <p class="form-subheading">{{ $sub ?? 'Enter your credentials to access the dashboard.' }}</p>

        <hr class="sep">

        @if($errors->any())
            <div class="flash-error">
                @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif

        @if(session('status'))
            <div class="flash-status"><p>{{ session('status') }}</p></div>
        @endif

        @yield('form')

        @yield('below_form')

        @yield('footer')
    </div>
</div>
@stack('scripts')
</body>
</html>
