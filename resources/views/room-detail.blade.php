@php use Illuminate\Support\Facades\Storage; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnKeep - Room {{ $room->room_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Playfair+Display:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box} body{margin:0;font-family:'Inter',sans-serif;background:#FAFAF8;color:#1A1814}
        a{text-decoration:none} .page{max-width:1120px;margin:0 auto;padding:28px 18px 56px}
        .hero{display:grid;grid-template-columns:1.2fr .8fr;gap:18px;align-items:stretch}
        .panel{background:#fff;border:1px solid #EDEBE6;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.04)}
        .cover{min-height:320px;background:#f6f3ea;position:relative;overflow:hidden}
        .cover img{width:100%;height:100%;object-fit:cover;display:block}
        .badge{position:absolute;top:16px;left:16px;background:rgba(255,255,255,.92);padding:8px 12px;border-radius:999px;border:1px solid rgba(184,154,46,.18);font-size:.72rem;letter-spacing:.14em;text-transform:uppercase;font-weight:700;color:#9A7F20}
        .content{padding:28px}
        .eyebrow{font-size:.72rem;letter-spacing:.16em;text-transform:uppercase;color:#B89A2E;font-weight:700;margin-bottom:10px}
        h1{font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3rem);margin:0 0 8px}
        .sub{color:#7A766E;line-height:1.7;margin:0 0 18px}
        .meta{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:18px 0}
        .meta div{padding:14px;border:1px solid #EDEBE6;border-radius:12px;background:#FAFAF8}
        .meta small{display:block;font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;color:#9C9588;font-weight:700;margin-bottom:6px}
        .meta strong{font-size:.98rem;color:#1A1814}
        .desc{padding:18px 0 0;color:#57534E;line-height:1.8}
        .amenities{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}
        .amenity{padding:8px 12px;border:1px solid #EDEBE6;border-radius:999px;font-size:.78rem;color:#57534E;background:#fff}
        .actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:12px 18px;border-radius:10px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;font-size:.8rem}
        .btn-primary{background:#B89A2E;color:#fff;box-shadow:0 6px 18px rgba(184,154,46,.22)}
        .btn-outline{background:#fff;border:1px solid #E5E0D8;color:#57534E}
        .section-title{font-family:'Playfair Display',serif;font-size:1.25rem;margin:0 0 12px}
        .stack{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;margin-top:18px}
        .box{padding:18px;border:1px solid #EDEBE6;border-radius:16px;background:#fff}
        .box p{margin:0;color:#57534E;line-height:1.7}
        @media (max-width: 860px){.hero,.stack{grid-template-columns:1fr}}
    </style>
</head>
<body>
    <div class="page">
        <div class="hero">
            <div class="panel">
                <div class="cover">
                    @if($room->image)
                        <img src="{{ asset('storage/' . $room->image) }}" alt="Room {{ $room->room_number }}">
                    @elseif($room->roomType?->image)
                        <img src="{{ asset('storage/' . $room->roomType->image) }}" alt="Room {{ $room->room_number }}">
                    @endif
                    <div class="badge">Book Now</div>
                </div>
                <div class="content">
                    <div class="eyebrow">Room Details</div>
                    <h1>Room {{ $room->room_number }}</h1>
                    <p class="sub">{{ $room->roomType->name ?? 'Room' }} • Floor {{ $room->floor }} • {{ ucfirst($room->status) }}</p>
                    <div class="actions">
                        <a href="{{ route('booking.wizard.welcome') }}" class="btn btn-primary"><i class="fa-solid fa-calendar-plus"></i> Book Now</a>
                        <a href="{{ route('welcome') }}#rooms" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to Rooms</a>
                    </div>
                </div>
            </div>
            <div class="panel content">
                <div class="section-title">Quick Specs</div>
                <div class="meta">
                    <div><small>Type</small><strong>{{ $room->roomType->name ?? 'Unknown' }}</strong></div>
                    <div><small>Floor</small><strong>{{ $room->floor }}</strong></div>
                    <div><small>Max Guests</small><strong>{{ $room->roomType->max_occupancy ?? 1 }}</strong></div>
                    <div><small>Rate/Night</small><strong>₱{{ number_format($room->roomType->base_price ?? 0, 0) }}</strong></div>
                </div>
                <div class="section-title">What’s Inside</div>
                <div class="desc">{{ $room->roomType->description ?? 'A thoughtfully appointed room prepared for a comfortable stay.' }}</div>
                <div class="amenities">
                    <span class="amenity"><i class="fa-solid fa-wifi"></i> WiFi</span>
                    <span class="amenity"><i class="fa-solid fa-snowflake"></i> Air-conditioning</span>
                    <span class="amenity"><i class="fa-solid fa-bath"></i> Private Bath</span>
                    <span class="amenity"><i class="fa-solid fa-bed"></i> Comfortable Bedding</span>
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="box">
                <div class="section-title">Good to Know</div>
                <p>Rooms marked booked are unavailable for overlapping dates, but you can still view the details and continue to booking if dates allow.</p>
            </div>
            <div class="box">
                <div class="section-title">Booking Flow</div>
                <p>Use <strong>Book Now</strong> to enter the 4-step reservation flow and confirm your dates, guests, details, and payment.</p>
            </div>
        </div>
    </div>
</body>
</html>
