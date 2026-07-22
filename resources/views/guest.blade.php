@php use Illuminate\Support\Facades\Storage; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>InnKeep Hotel — Luxury Accommodations</title>
<meta name="description" content="InnKeep Hotel offers elegant rooms and suites for every occasion. Browse 10 room types across 8 floors with world-class amenities.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
<link rel="preconnect" href="https://images.unsplash.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" media="print" onload="this.media='all'">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --gold:#B89A2E;--gold-light:#D4B94A;--gold-dark:#9A7F20;
  --cream:#FAFAF8;--warm-white:#FFFFFF;--warm-gray-50:#F5F4F0;--warm-gray-100:#ECEAE4;
  --warm-gray-200:#E0DDD5;--warm-gray-300:#C9C5BC;--warm-gray-400:#A8A49B;
  --warm-gray-500:#7A766E;--warm-gray-600:#5C584F;--warm-gray-700:#3D3A33;--warm-gray-800:#2A2823;
  --text-primary:#2A2823;--text-secondary:#5C584F;--text-muted:#A8A49B;
  --bg-primary:#FFFFFF;--bg-secondary:#FAFAF8;--bg-tertiary:#F5F4F0;
  --surface:#FFFFFF;--surface-hover:#F5F4F0;
  --border:#E0DDD5;--border-soft:#ECEAE4;--border-focus:#C9C5BC;
  --shadow-sm:0 1px 3px rgba(42,40,35,.04),0 1px 2px rgba(42,40,35,.03);
  --shadow:0 2px 8px rgba(42,40,35,.06),0 1px 3px rgba(42,40,35,.04);
  --shadow-md:0 4px 12px rgba(42,40,35,.08),0 2px 4px rgba(42,40,35,.04);
  --shadow-lg:0 8px 24px rgba(42,40,35,.10),0 4px 8px rgba(42,40,35,.05);
  --radius-sm:6px;--radius:8px;--radius-lg:12px;--radius-xl:16px;
  --transition:all 0.2s ease;
}
html{scroll-behavior:smooth}
body{font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;background:var(--bg-secondary);color:var(--text-primary);line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden}
h1,h2,h3{font-family:'Playfair Display',serif;line-height:1.2;color:var(--text-primary)}
a{text-decoration:none;transition:var(--transition)}
img{max-width:100%;display:block}

/* ── NAV ── */
nav{position:fixed;top:0;left:0;right:0;z-index:100;display:flex;align-items:center;justify-content:space-between;padding:16px 32px;background:rgba(255,255,255,.92);backdrop-filter:blur(20px);border-bottom:1px solid var(--border-soft);transition:all .3s ease}
nav.scrolled{box-shadow:var(--shadow)}
.nav-brand{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:var(--text-primary);letter-spacing:.02em;display:flex;align-items:center;gap:10px}
.nav-brand-icon{width:36px;height:36px;background:linear-gradient(135deg,#1A1814,#2A2520);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#B89A2E;font-size:1rem;flex-shrink:0;box-shadow:0 2px 12px rgba(184,154,46,.25),inset 0 1px 0 rgba(255,255,255,.06)}
.nav-links-right{display:flex;align-items:center;gap:4px}
.nav-link{font-size:.875rem;font-weight:500;color:var(--text-secondary);padding:8px 16px;border-radius:var(--radius);transition:var(--transition)}
.nav-link:hover{color:var(--text-primary);background:var(--warm-gray-50)}
.nav-cta{font-size:.875rem;font-weight:600;color:#fff;background:var(--gold);padding:10px 20px;border-radius:var(--radius);transition:var(--transition)}
.nav-cta:hover{background:var(--gold-dark);transform:translateY(-1px)}

/* ── HERO ── */
.hero{min-height:70vh;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:140px 24px 60px;position:relative;z-index:1;overflow:hidden}
.hero::before{content:'';position:absolute;top:-80px;right:-120px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(184,154,46,.08) 0%,transparent 70%);pointer-events:none}
.hero::after{content:'';position:absolute;bottom:-60px;left:-80px;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(184,154,46,.06) 0%,transparent 70%);pointer-events:none}
.hero-abstract-line{position:absolute;top:50%;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(184,154,46,.12),transparent);pointer-events:none}
.hero-eyebrow{display:inline-flex;align-items:center;gap:8px;background:var(--warm-white);border:1px solid var(--border);padding:8px 16px;border-radius:100px;font-size:.75rem;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);font-weight:600;margin-bottom:24px;animation:fadeUp .8s ease both}
.eyebrow-dot{width:8px;height:8px;border-radius:50%;background:#10b981;animation:dotPulse 2s ease infinite}
@keyframes dotPulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(.8)}}
.hero-h1{font-size:clamp(2.2rem,5vw,3.8rem);font-weight:700;color:var(--text-primary);margin-bottom:20px;animation:fadeUp .9s ease .1s both}
.hero-h1 em{font-style:italic;color:var(--gold)}
.hero-p{font-size:1.1rem;color:var(--text-secondary);max-width:560px;margin:0 auto 36px;line-height:1.7;animation:fadeUp .9s ease .2s both}
.hero-stats{display:flex;gap:48px;animation:fadeUp .9s ease .3s both}
.hero-stat{text-align:center}
.hero-stat strong{display:block;font-family:'Playfair Display',serif;font-size:2rem;color:var(--gold);font-weight:700}
.hero-stat span{font-size:.72rem;text-transform:uppercase;letter-spacing:.1em;color:var(--text-muted);font-weight:500}

/* filter pills */
.filter-wrap{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:8px;margin-top:40px;animation:fadeUp .9s ease .4s both}
.filter-pill{display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border:1px solid var(--border);border-radius:100px;font-size:.8rem;font-weight:500;color:var(--text-secondary);cursor:pointer;background:var(--warm-white);transition:var(--transition)}
.filter-pill:hover{border-color:var(--gold);color:var(--gold);background:var(--warm-gray-50)}
.filter-pill.active{border-color:var(--gold);color:#fff;background:var(--gold)}
.filter-pill i{font-size:.8rem}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}

/* ── SECTIONS ── */
.divider{height:1px;background:var(--border-soft);position:relative;z-index:1;margin:0}
.section-pad{padding:80px 32px;max-width:1400px;margin:0 auto}
.section-label{font-size:.75rem;letter-spacing:.15em;text-transform:uppercase;color:var(--gold);font-weight:600;display:block;margin-bottom:8px}
.section-title{font-family:'Playfair Display',serif;font-size:clamp(1.6rem,3vw,2.2rem);margin-bottom:12px}
.section-sub{font-size:1rem;max-width:560px;line-height:1.7}

/* ── HOTEL AMENITIES ── */
.amenities-section{position:relative;z-index:1}
.amenities-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-top:36px}
.amenity-card{background:var(--warm-white);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px 20px;text-align:center;transition:var(--transition);position:relative;overflow:hidden}
.amenity-card::after{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--gold),transparent);opacity:0;transition:opacity .3s}
.amenity-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-md);border-color:var(--border-focus)}
.amenity-card:hover::after{opacity:1}
.amenity-icon{width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,rgba(184,154,46,.08),rgba(184,154,46,.03));border:1px solid rgba(184,154,46,.15);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:1.2rem;color:var(--gold)}
.amenity-card h4{font-family:'Inter',sans-serif;font-size:.88rem;font-weight:600;color:var(--text-primary);margin-bottom:4px}
.amenity-card p{font-size:.78rem;color:var(--text-muted);line-height:1.5}

/* ── STATS STRIP ── */
.stats-strip{padding:60px 32px;position:relative;overflow:hidden}
.stats-grid{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:32px;text-align:center;position:relative;z-index:1}
.stats-num{font-family:'Playfair Display',serif;font-size:clamp(2rem,3vw,2.8rem);font-weight:700;margin-bottom:4px}
.stats-label{font-size:.78rem;text-transform:uppercase;letter-spacing:.12em;font-weight:500}

/* ── POLICIES ── */
.policies-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px;margin-top:36px}
.policy-card{background:var(--warm-white);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;display:flex;gap:16px;transition:var(--transition)}
.policy-card:hover{border-color:var(--border-focus);box-shadow:var(--shadow)}
.policy-icon{width:40px;height:40px;border-radius:10px;background:var(--warm-gray-50);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:1rem;flex-shrink:0}
.policy-card h4{font-family:'Inter',sans-serif;font-size:.9rem;font-weight:600;color:var(--text-primary);margin-bottom:4px}
.policy-card p{font-size:.82rem;color:var(--text-secondary);line-height:1.6}

/* ── TESTIMONIALS ── */
.testimonials-section{position:relative;overflow:hidden}
.testimonials-section::before{content:'';position:absolute;top:-40px;right:10%;width:250px;height:250px;border-radius:50%;background:radial-gradient(circle,rgba(184,154,46,.04) 0%,transparent 70%);pointer-events:none}
.testimonials-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;margin-top:36px}
.testimonial-card{background:var(--bg-secondary);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px;position:relative;transition:var(--transition)}
.testimonial-card:hover{border-color:var(--border-focus);box-shadow:var(--shadow-md)}
.testimonial-stars{display:flex;gap:2px;margin-bottom:12px}
.testimonial-stars i{color:var(--gold);font-size:.85rem}
.testimonial-text{font-size:.92rem;color:var(--text-secondary);line-height:1.7;margin-bottom:16px;font-style:italic}
.testimonial-author{display:flex;align-items:center;gap:12px}
.testimonial-avatar{width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;color:#fff;font-size:.85rem;font-weight:700}
.testimonial-name{font-size:.85rem;font-weight:600;color:var(--text-primary)}
.testimonial-meta{font-size:.75rem;color:var(--text-muted)}
.testimonial-quote{position:absolute;top:16px;right:20px;font-family:'Playfair Display',serif;font-size:3rem;color:var(--border);line-height:1;pointer-events:none}

/* ── CONTACT ── */
.contact-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;margin-top:36px}
.contact-card{background:var(--warm-white);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;text-align:center;transition:var(--transition)}
.contact-card:hover{border-color:var(--gold);box-shadow:var(--shadow-md)}
.contact-icon{width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,rgba(184,154,46,.08),rgba(184,154,46,.02));border:1px solid rgba(184,154,46,.15);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:var(--gold);font-size:1.1rem}
.contact-card h4{font-family:'Inter',sans-serif;font-size:.88rem;font-weight:600;color:var(--text-primary);margin-bottom:4px}
.contact-card p{font-size:.82rem;color:var(--text-secondary);line-height:1.5}
.contact-card a{color:var(--gold);font-weight:500}
.contact-card a:hover{text-decoration:underline}

/* ── ROOMS SECTION ── */
.rooms-section{position:relative;z-index:1}
.rooms-section::before{content:'';position:absolute;top:40px;right:60px;width:200px;height:200px;border:1px solid rgba(184,154,46,.06);border-radius:50%;pointer-events:none}
.rooms-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:40px}
.rooms-count{font-size:.8rem;text-transform:uppercase;letter-spacing:.1em;color:var(--text-muted);font-weight:600}
.rooms-count span{color:var(--gold);font-family:'JetBrains Mono',monospace;font-weight:600}

/* ── ROOM CARDS ── */
.rooms-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:24px}
.room-card{background:var(--warm-white);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;display:flex;flex-direction:column;transition:var(--transition);animation:fadeUp .6s ease both;box-shadow:var(--shadow-sm)}
.room-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);border-color:var(--border-focus)}
.room-card::after{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--gold),transparent);opacity:0;transition:opacity .3s ease;border-radius:var(--radius-lg) var(--radius-lg) 0 0}
.room-card:hover::after{opacity:1}
.room-photo{position:relative;height:240px;overflow:hidden;flex-shrink:0;background:var(--warm-gray-50)}
.room-photo img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease;display:block}
.room-card:hover .room-photo img{transform:scale(1.05)}
.room-photo-fallback{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:4rem;position:relative}
.fallback-deluxe{background:linear-gradient(135deg,#EDE9DA 0%,#D4C9A8 60%,#C5B98C 100%)}
.fallback-suite{background:linear-gradient(135deg,#E8E4D8 0%,#D8D0BC 60%,#C9BFA3 100%)}
.fallback-family{background:linear-gradient(135deg,#E5E8DB 0%,#C9D4B5 60%,#B5C49A 100%)}
.fallback-classic{background:linear-gradient(135deg,#F0EDE5 0%,#E0DAC8 60%,#D0C8B0 100%)}
.fallback-default{background:linear-gradient(135deg,#EAE7E0 0%,#D8D3C8 60%,#C8C1B3 100%)}
.room-photo-overlay{position:absolute;inset:0;background:linear-gradient(to bottom,transparent 50%,rgba(42,40,35,.55) 100%)}
.room-photo-badge{position:absolute;top:16px;left:16px;display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.92);backdrop-filter:blur(8px);border:1px solid var(--border-soft);border-radius:100px;padding:6px 14px;font-size:.7rem;letter-spacing:.08em;text-transform:uppercase;color:#10b981;font-weight:600}
.room-status-dot{width:6px;height:6px;border-radius:50%;background:#10b981;flex-shrink:0;animation:dotPulse 2.5s ease infinite}
.room-photo-price{position:absolute;bottom:16px;right:16px;font-family:'Playfair Display',serif;font-size:1.4rem;color:#fff;font-weight:700;text-shadow:0 2px 8px rgba(0,0,0,.3)}
.room-photo-price span{font-family:'Inter',sans-serif;font-size:.75rem;color:rgba(255,255,255,.8);font-weight:400}
.room-body{padding:24px;display:flex;flex-direction:column;flex:1}
.room-type-tag{font-size:.7rem;letter-spacing:.15em;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:8px;display:flex;align-items:center;gap:6px}
.room-name{font-size:1.25rem;color:var(--text-primary);margin-bottom:12px;font-weight:600}
.room-desc{font-size:.9rem;color:var(--text-secondary);line-height:1.6;margin-bottom:20px;flex:1}
.room-amenities{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px}
.amenity{font-size:.75rem;font-weight:500;color:var(--text-secondary);background:var(--warm-gray-50);border:1px solid var(--border);padding:6px 12px;border-radius:100px;display:flex;align-items:center;gap:6px;transition:var(--transition)}
.amenity:hover{border-color:var(--gold);color:var(--gold)}
.amenity i{color:var(--gold);font-size:.75rem}
.room-footer{display:flex;align-items:center;justify-content:space-between;padding-top:20px;border-top:1px solid var(--border);gap:12px}
.room-cap{display:flex;align-items:center;gap:6px;font-size:.85rem;color:var(--text-secondary);font-weight:500}
.room-cap i{color:var(--gold);font-size:.8rem}
.btn-book{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;background:var(--gold);color:#fff;border-radius:var(--radius);font-size:.875rem;font-weight:600;letter-spacing:.02em;text-transform:uppercase;transition:var(--transition);white-space:nowrap}
.btn-book:hover{background:var(--gold-dark);transform:translateY(-2px)}

/* Empty state */
.empty-state{grid-column:1/-1;text-align:center;padding:80px 24px;border:2px dashed var(--border);border-radius:var(--radius-lg);background:var(--warm-white)}
.empty-state-icon{font-size:3.5rem;margin-bottom:16px;opacity:.3}
.empty-state h3{font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--text-primary);margin-bottom:8px}
.empty-state p{color:var(--text-secondary);font-size:.95rem}

/* ── QUOTE ── */
.quote-strip{position:relative;z-index:1;padding:80px 32px;text-align:center;border-top:1px solid var(--border-soft);border-bottom:1px solid var(--border-soft);overflow:hidden;max-width:1400px;margin:0 auto}
.quote-strip::before{content:'';position:absolute;top:-40px;left:10%;width:250px;height:250px;border-radius:50%;background:radial-gradient(circle,rgba(184,154,46,.04) 0%,transparent 70%);pointer-events:none}
.quote-bg{position:absolute;top:-40px;left:50%;transform:translateX(-50%);font-family:'Playfair Display',serif;font-size:20rem;color:var(--warm-gray-50);pointer-events:none;line-height:1;user-select:none}
.quote-text{font-family:'Playfair Display',serif;font-size:clamp(1.2rem,2vw,1.8rem);font-style:italic;color:var(--text-primary);max-width:650px;margin:0 auto 16px;line-height:1.5;position:relative;z-index:1}
.quote-text em{color:var(--gold);font-style:normal}
.quote-attr{font-size:.8rem;letter-spacing:.15em;text-transform:uppercase;color:var(--text-muted);position:relative;z-index:1;font-weight:600}

/* ── FOOTER ── */
footer{position:relative;z-index:1;padding:48px 32px 32px;border-top:1px solid var(--border-soft)}
.footer-top{max-width:1400px;margin:0 auto;display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:40px}
.footer-brand{font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--text-primary);letter-spacing:.02em;display:flex;align-items:center;gap:10px;font-weight:700;margin-bottom:12px}
.footer-brand-icon{width:36px;height:36px;background:var(--gold);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem}
.footer-desc{font-size:.88rem;color:var(--text-secondary);line-height:1.7;max-width:320px}
.footer-col h4{font-family:'Inter',sans-serif;font-size:.75rem;letter-spacing:.15em;text-transform:uppercase;color:var(--text-muted);font-weight:600;margin-bottom:16px}
.footer-col a{display:block;font-size:.88rem;color:var(--text-secondary);padding:4px 0;transition:var(--transition)}
.footer-col a:hover{color:var(--gold)}
.footer-bottom{max-width:1400px;margin:0 auto;padding-top:24px;border-top:1px solid var(--border-soft);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.footer-copy{font-size:.82rem;color:var(--text-muted)}
.footer-links{display:flex;gap:20px}
.footer-links a{font-size:.82rem;color:var(--text-muted);transition:var(--transition)}
.footer-links a:hover{color:var(--gold)}

/* ── Responsive ── */
@media(max-width:900px){
  nav{padding:16px 24px}
  .section-pad{padding:60px 24px}
  .stats-grid{grid-template-columns:repeat(2,1fr);gap:24px}
  .footer-top{grid-template-columns:1fr 1fr}
  .hero-stats{gap:32px}
}
@media(max-width:600px){
  .rooms-grid{grid-template-columns:1fr}
  .hero{padding:120px 20px 40px}
  .hero-stats{gap:20px}
  .filter-wrap{gap:6px}
  .nav-brand{font-size:1.25rem}
  .nav-brand-icon{width:32px;height:32px;font-size:.9rem}
  .stats-grid{grid-template-columns:1fr 1fr}
  .footer-top{grid-template-columns:1fr}
  .testimonials-grid{grid-template-columns:1fr}
}

/* ── DARK DESIGN — Landing Page ── */
.lp-nav-dark{background:rgba(10,10,10,.92);border-bottom-color:#1a1a1a}
.lp-nav-dark.scrolled{background:rgba(10,10,10,.96);box-shadow:0 2px 12px rgba(0,0,0,.4)}
.lp-nav-dark .nav-brand{color:#fff}
.lp-nav-dark .nav-link{color:rgba(255,255,255,.45)}
.lp-nav-dark .nav-link:hover{color:#fff;background:rgba(255,255,255,.06)}
.lp-nav-dark .nav-cta{background:var(--gold);color:#fff}
.lp-nav-dark .nav-cta:hover{background:var(--gold-dark)}

.lp-hero-dark{background:linear-gradient(135deg,rgba(10,10,10,.88) 0%,rgba(17,17,17,.82) 30%,rgba(13,27,42,.85) 80%,rgba(26,26,26,.88) 100%),url('https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=1600&q=80') center/cover no-repeat fixed}
.lp-hero-dark::before{background:radial-gradient(circle,rgba(184,154,46,.08) 0%,transparent 70%)}
.lp-hero-dark::after{border:1px solid rgba(255,255,255,.03)}
.lp-hero-dark .hero-eyebrow{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.08);color:var(--gold)}
.lp-hero-dark .hero-h1{color:#fff}
.lp-hero-dark .hero-p{color:rgba(255,255,255,.5)}
.lp-hero-dark .hero-stat strong{color:var(--gold)}
.lp-hero-dark .hero-stat span{color:rgba(255,255,255,.35)}
.lp-hero-dark .filter-pill{background:rgba(255,255,255,.04);border-color:rgba(255,255,255,.08);color:rgba(255,255,255,.5)}
.lp-hero-dark .filter-pill:hover{border-color:rgba(184,154,46,.4);color:var(--gold);background:rgba(184,154,46,.06)}
.lp-hero-dark .filter-pill.active{background:var(--gold);border-color:var(--gold);color:#fff}
.lp-hero-dark .hero-abstract-line{background:linear-gradient(90deg,transparent,rgba(184,154,46,.15),transparent)}

.lp-stats-dark{background:linear-gradient(135deg,rgba(10,10,10,.90) 0%,rgba(17,17,17,.85) 50%,rgba(13,27,42,.88) 100%),url('https://images.unsplash.com/photo-1549294413-26f195200c16?w=1400&q=80') center/cover no-repeat fixed}
.lp-stats-dark::before{background:radial-gradient(circle,rgba(184,154,46,.1) 0%,transparent 70%)}
.lp-stats-dark .stats-num{color:var(--gold)}
.lp-stats-dark .stats-label{color:rgba(255,255,255,.4)}

.lp-dark-section .section-label{color:var(--gold)}
.lp-dark-section .section-title{color:#fff}
.lp-dark-section .section-sub{color:rgba(255,255,255,.45)}

.lp-amenity-dark{background:linear-gradient(135deg,rgba(17,17,17,.92),rgba(26,26,26,.88));border-color:rgba(255,255,255,.06)}
.lp-amenity-dark:hover{border-color:rgba(184,154,46,.3);background:#161616}
.lp-amenity-dark h4{color:rgba(255,255,255,.85)}
.lp-amenity-dark p{color:rgba(255,255,255,.4)}
.lp-amenity-dark::after{background:linear-gradient(90deg,transparent,var(--gold),transparent)}

.lp-quote-dark{background:linear-gradient(135deg,rgba(10,10,10,.90),rgba(17,17,17,.85)),url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1400&q=80') center/cover no-repeat fixed}
.lp-quote-dark .quote-bg{color:#1a1a1a}
.lp-quote-dark .quote-text{color:rgba(255,255,255,.8)}
.lp-quote-dark .quote-text em{color:var(--gold)}
.lp-quote-dark .quote-attr{color:rgba(255,255,255,.35)}

.lp-rooms-dark .room-card{background:linear-gradient(135deg,rgba(17,17,17,.92),rgba(26,26,26,.88));border-color:rgba(255,255,255,.06)}
.lp-rooms-dark .room-card:hover{border-color:rgba(184,154,46,.3)}
.lp-rooms-dark .room-name{color:rgba(255,255,255,.9)}
.lp-rooms-dark .room-desc{color:rgba(255,255,255,.4)}
.lp-rooms-dark .room-type-tag{color:var(--gold)}
.lp-rooms-dark .amenity{background:rgba(255,255,255,.04);border-color:rgba(255,255,255,.08);color:rgba(255,255,255,.5)}
.lp-rooms-dark .amenity:hover{border-color:rgba(184,154,46,.3);color:var(--gold)}
.lp-rooms-dark .amenity i{color:var(--gold)}
.lp-rooms-dark .room-cap{color:rgba(255,255,255,.4)}
.lp-rooms-dark .room-cap i{color:var(--gold)}
.lp-rooms-dark .room-footer{border-top-color:#222}
.lp-rooms-dark .rooms-count{color:rgba(255,255,255,.35)}
.lp-rooms-dark .rooms-count span{color:var(--gold)}
.lp-rooms-dark .room-card::after{background:linear-gradient(90deg,transparent,var(--gold),transparent)}

.lp-testimonial-dark{background:linear-gradient(135deg,rgba(17,17,17,.90),rgba(26,26,26,.88)),url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=1400&q=80') center/cover no-repeat fixed;border-color:rgba(255,255,255,.06)}
.lp-testimonial-dark:hover{border-color:rgba(184,154,46,.25)}
.lp-testimonial-dark .testimonial-text{color:rgba(255,255,255,.5)}
.lp-testimonial-dark .testimonial-name{color:rgba(255,255,255,.85)}
.lp-testimonial-dark .testimonial-meta{color:rgba(255,255,255,.3)}
.lp-testimonial-dark .testimonial-quote{color:rgba(255,255,255,.06)}

.lp-policy-dark{background:linear-gradient(135deg,rgba(17,17,17,.90),rgba(26,26,26,.86));border-color:rgba(255,255,255,.06)}
.lp-policy-dark:hover{border-color:rgba(184,154,46,.2)}
.lp-policy-dark .policy-icon{background:rgba(184,154,46,.06);border-color:rgba(184,154,46,.12)}
.lp-policy-dark h4{color:rgba(255,255,255,.85)}
.lp-policy-dark p{color:rgba(255,255,255,.4)}

.lp-contact-dark{background:linear-gradient(135deg,rgba(10,10,10,.92),rgba(17,17,17,.88)),url('https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1400&q=80') center/cover no-repeat fixed;border-color:rgba(255,255,255,.05)}
.lp-contact-dark .contact-card{background:#111;border-color:#222}
.lp-contact-dark .contact-card:hover{border-color:rgba(184,154,46,.4)}
.lp-contact-dark .contact-card h4{color:rgba(255,255,255,.85)}
.lp-contact-dark .contact-card p{color:rgba(255,255,255,.45)}
.lp-contact-dark .contact-card a{color:var(--gold)}
.lp-contact-dark .section-label{color:var(--gold)}
.lp-contact-dark .section-title{color:#fff}
.lp-contact-dark .section-sub{color:rgba(255,255,255,.45)}

.lp-footer-dark{background:linear-gradient(135deg,rgba(10,10,10,.94),rgba(17,17,17,.92)),url('https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=1400&q=80') center/cover no-repeat fixed;border-color:rgba(255,255,255,.05)}
.lp-footer-dark .footer-brand{color:#fff}
.lp-footer-dark .footer-desc{color:rgba(255,255,255,.4)}
.lp-footer-dark .footer-col h4{color:rgba(255,255,255,.3)}
.lp-footer-dark .footer-col a{color:rgba(255,255,255,.5)}
.lp-footer-dark .footer-col a:hover{color:var(--gold)}
.lp-footer-dark .footer-bottom{border-color:#1a1a1a}
.lp-footer-dark .footer-copy{color:rgba(255,255,255,.25)}
.lp-footer-dark .footer-links a{color:rgba(255,255,255,.3)}
.lp-footer-dark .footer-links a:hover{color:var(--gold)}

/* ── MOTION PANELS ── */
.hero-ribbon {
  position: relative;
  overflow: hidden;
  border-top: 1px solid rgba(184,154,46,.12);
  border-bottom: 1px solid rgba(184,154,46,.12);
  background: rgba(10,10,10,.75);
  padding: 14px 0;
  z-index: 1;
}
.hero-ribbon-track {
  display: flex;
  gap: 18px;
  width: max-content;
  animation: ribbonScroll 28s linear infinite;
  padding-left: 24px;
}
.hero-ribbon-item {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 8px 14px;
  border: 1px solid rgba(255,255,255,.06);
  border-radius: 999px;
  background: rgba(255,255,255,.04);
  color: rgba(255,255,255,.78);
  font-size: .78rem;
  letter-spacing: .06em;
  white-space: nowrap;
}
.hero-ribbon-item i { color: var(--gold); }
.spotlight-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 16px;
  margin-top: 24px;
}
.spotlight-card {
  background: linear-gradient(180deg, rgba(17,17,17,.88), rgba(26,26,26,.82));
  border: 1px solid rgba(255,255,255,.06);
  border-radius: var(--radius-lg);
  padding: 20px;
  position: relative;
  overflow: hidden;
  min-height: 150px;
}
.spotlight-card::after {
  content: '';
  position: absolute;
  inset: auto -40px -50px auto;
  width: 120px;
  height: 120px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(184,154,46,.18) 0%, transparent 72%);
}
.spotlight-kicker {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: .68rem;
  letter-spacing: .14em;
  text-transform: uppercase;
  color: var(--gold);
  font-weight: 700;
  margin-bottom: 12px;
}
.spotlight-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.25rem;
  color: #fff;
  margin-bottom: 8px;
}
.spotlight-copy {
  font-size: .88rem;
  color: rgba(255,255,255,.5);
  line-height: 1.65;
  max-width: 28ch;
}
@keyframes ribbonScroll {
  from { transform: translateX(0); }
  to { transform: translateX(-50%); }
}
</style>
</head>
<body>

<!-- NAV -->
<nav id="nav" class="lp-nav-dark">
    <div class="nav-brand"><div class="nav-brand-icon" style="position:relative;background:linear-gradient(135deg,#1A1814,#2A2520);box-shadow:0 2px 12px rgba(184,154,46,.25),inset 0 1px 0 rgba(255,255,255,.06);"><i class="fa-solid fa-hotel" style="color:#B89A2E;"></i><div style="position:absolute;top:-2px;right:-2px;width:10px;height:10px;background:linear-gradient(135deg,#B89A2E,#D4AF37);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:5px;color:#1A1814;border:2px solid #0a0a0a;"><i class="fa-solid fa-crown" style="font-size:5px;"></i></div></div><div style="display:flex;flex-direction:column;gap:1px;line-height:1.2;"><div style="display:flex;align-items:center;gap:8px;"><span style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:#fff;letter-spacing:.02em;">InnKeep</span></div><div style="display:flex;align-items:center;gap:4px;"><div style="height:2px;background:linear-gradient(90deg,#B89A2E,transparent);border-radius:2px;max-width:60px;"></div><span style="font-size:8px;color:#B89A2E;letter-spacing:.04em;">&#9670;</span></div></div></div>
    <div class="nav-links-right">
        <a href="{{ route('booking.wizard.welcome') }}" class="nav-cta">Book Now</a>
        <a href="#amenities" class="nav-link">Amenities</a>
        <a href="#rooms" class="nav-link">Rooms</a>
        <a href="#policies" class="nav-link">Policies</a>
        <a href="#contact" class="nav-link">Contact</a>
        @auth
            <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="nav-link" style="background:none;border:none;cursor:pointer;font-family:inherit;">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="nav-link">Login</a>
            <a href="{{ route('register') }}" class="nav-cta">Register</a>
        @endauth
    </div>
</nav>

<!-- HERO -->
<section class="hero lp-hero-dark">
    <div class="hero-abstract-line"></div>
    <div class="hero-eyebrow"><div class="eyebrow-dot"></div>Now Accepting Reservations</div>
    <h1 class="hero-h1">Where luxury meets <em>precision</em></h1>
    <p class="hero-p">
        Nestled in the heart of the city, InnKeep Hotel offers 50 elegantly designed rooms across 10 unique categories — from cozy singles to a full-floor presidential suite.
    </p>
    <div class="hero-stats">
        <div class="hero-stat"><strong>50</strong><span>Rooms</span></div>
        <div class="hero-stat"><strong>10</strong><span>Room Types</span></div>
        <div class="hero-stat"><strong>8</strong><span>Floors</span></div>
        <div class="hero-stat"><strong>24/7</strong><span>Service</span></div>
    </div>
    <div class="filter-wrap">
        <button class="filter-pill active" data-filter="all">
            <i class="fa-solid fa-border-all"></i> All Rooms
        </button>
        @foreach($roomTypes as $type)
        <button class="filter-pill" data-filter="{{ Str::slug($type->name) }}">
            <i class="fa-solid fa-door-open"></i> {{ $type->name }}
        </button>
        @endforeach
    </div>
</section>

<div class="hero-ribbon">
    <div class="hero-ribbon-track" aria-hidden="true">
        <span class="hero-ribbon-item"><i class="fa-solid fa-sparkles"></i> Fresh linens & quiet rooms</span>
        <span class="hero-ribbon-item"><i class="fa-solid fa-bell-concierge"></i> Concierge support anytime</span>
        <span class="hero-ribbon-item"><i class="fa-solid fa-mug-hot"></i> Morning-ready service</span>
        <span class="hero-ribbon-item"><i class="fa-solid fa-wifi"></i> Fast WiFi everywhere</span>
        <span class="hero-ribbon-item"><i class="fa-solid fa-suitcase-rolling"></i> Easy check-in flow</span>
        <span class="hero-ribbon-item"><i class="fa-solid fa-camera-retro"></i> Scenic room views</span>
        <span class="hero-ribbon-item"><i class="fa-solid fa-sparkles"></i> Fresh linens & quiet rooms</span>
        <span class="hero-ribbon-item"><i class="fa-solid fa-bell-concierge"></i> Concierge support anytime</span>
        <span class="hero-ribbon-item"><i class="fa-solid fa-mug-hot"></i> Morning-ready service</span>
        <span class="hero-ribbon-item"><i class="fa-solid fa-wifi"></i> Fast WiFi everywhere</span>
    </div>
</div>

<section class="section-pad lp-dark-section" style="background:linear-gradient(180deg,rgba(10,10,10,.55) 0%,rgba(17,17,17,.5) 100%),url('https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?w=1400&q=80') center/cover no-repeat fixed">
    <span class="section-label">Featured Moments</span>
    <h2 class="section-title">Little things that make the stay feel alive</h2>
    <p class="section-sub">A few more reasons the hotel feels active, polished, and ready for the next arrival.</p>
    <div class="spotlight-grid">
        <div class="spotlight-card">
            <div class="spotlight-kicker"><i class="fa-solid fa-circle-play"></i> Always in motion</div>
            <div class="spotlight-title">Smooth arrival flow</div>
            <div class="spotlight-copy">Rooms, receipts, and check-in details are kept easy to scan so the whole stay starts faster.</div>
        </div>
        <div class="spotlight-card">
            <div class="spotlight-kicker"><i class="fa-solid fa-moon"></i> Quiet comfort</div>
            <div class="spotlight-title">Designed to settle in</div>
            <div class="spotlight-copy">A calm palette, soft lighting, and room-first layout keep the page feeling relaxed.</div>
        </div>
        <div class="spotlight-card">
            <div class="spotlight-kicker"><i class="fa-solid fa-star"></i> Guest favorite</div>
            <div class="spotlight-title">Helpful from the first glance</div>
            <div class="spotlight-copy">Clear room types, fast booking paths, and live availability keep the experience moving.</div>
        </div>
    </div>
</section>

<div class="divider"></div>

<!-- HOTEL AMENITIES -->
<section class="section-pad amenities-section lp-dark-section" id="amenities" style="background:linear-gradient(180deg,rgba(10,10,10,.6) 0%,rgba(17,17,17,.5) 100%),url('https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=1400&q=80') center/cover no-repeat fixed">
    <span class="section-label">Hotel Facilities</span>
    <h2 class="section-title">World-class amenities</h2>
    <p class="section-sub">Everything you need for a comfortable and memorable stay, all under one roof.</p>
    <div class="amenities-grid">
        <div class="amenity-card lp-amenity-dark">
            <div class="amenity-icon"><i class="fa-solid fa-utensils"></i></div>
            <h4>Restaurant & Bar</h4>
            <p>Fine dining with local and international cuisine, open daily from 6AM to 11PM.</p>
        </div>
        <div class="amenity-card lp-amenity-dark">
            <div class="amenity-icon"><i class="fa-solid fa-person-swimming"></i></div>
            <h4>Infinity Pool</h4>
            <p>Rooftop heated pool with panoramic city views and poolside service.</p>
        </div>
        <div class="amenity-card lp-amenity-dark">
            <div class="amenity-icon"><i class="fa-solid fa-dumbbell"></i></div>
            <h4>Fitness Center</h4>
            <p>State-of-the-art gym with cardio, weights, and personal training available.</p>
        </div>
        <div class="amenity-card lp-amenity-dark">
            <div class="amenity-icon"><i class="fa-solid fa-spa"></i></div>
            <h4>Spa & Wellness</h4>
            <p>Full-service spa offering massages, facials, and relaxation treatments.</p>
        </div>
        <div class="amenity-card lp-amenity-dark">
            <div class="amenity-icon"><i class="fa-solid fa-wifi"></i></div>
            <h4>Free High-Speed WiFi</h4>
            <p>Complimentary fiber-optic internet access throughout the entire property.</p>
        </div>
        <div class="amenity-card lp-amenity-dark">
            <div class="amenity-icon"><i class="fa-solid fa-square-parking"></i></div>
            <h4>Valet Parking</h4>
            <p>Secure underground parking with complimentary valet for suite guests.</p>
        </div>
        <div class="amenity-card lp-amenity-dark">
            <div class="amenity-icon"><i class="fa-solid fa-concierge-bell"></i></div>
            <h4>24/7 Concierge</h4>
            <p>Dedicated concierge team for tours, reservations, and special arrangements.</p>
        </div>
        <div class="amenity-card lp-amenity-dark">
            <div class="amenity-icon"><i class="fa-solid fa-shirt"></i></div>
            <h4>Laundry Service</h4>
            <p>Same-day laundry and dry cleaning available Monday through Saturday.</p>
        </div>
    </div>
</section>

<!-- STATS STRIP -->
<div class="stats-strip lp-stats-dark" style="border-top:1px solid rgba(184,154,46,.15);border-bottom:1px solid rgba(184,154,46,.15)">
    <div class="stats-grid">
        <div><div class="stats-num">12+</div><div class="stats-label">Years of Excellence</div></div>
        <div><div class="stats-num">15,000+</div><div class="stats-label">Happy Guests</div></div>
        <div><div class="stats-num">4.8</div><div class="stats-label">Guest Rating</div></div>
        <div><div class="stats-num">98%</div><div class="stats-label">Satisfaction Rate</div></div>
    </div>
</div>

<!-- EXPERIENCE HIGHLIGHTS -->
<section class="section-pad lp-dark-section" id="highlights" style="background:linear-gradient(180deg,rgba(10,10,10,.55) 0%,rgba(17,17,17,.5) 100%),url('https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=1400&q=80') center/cover no-repeat fixed">
    <span class="section-label">Why Guests Choose Us</span>
    <h2 class="section-title">More than a room</h2>
    <p class="section-sub">Small details, steady service, and a calm stay experience built around convenience.</p>
    <div class="policies-grid">
        <div class="policy-card lp-policy-dark">
            <div class="policy-icon"><i class="fa-solid fa-bell-concierge"></i></div>
            <div><h4>Personal Concierge</h4><p>Help with requests, local recommendations, and smooth check-ins any time of day.</p></div>
        </div>
        <div class="policy-card lp-policy-dark">
            <div class="policy-icon"><i class="fa-solid fa-mattress-pillow"></i></div>
            <div><h4>Comfort First</h4><p>Soft bedding, quiet spaces, and room setups designed for real rest.</p></div>
        </div>
        <div class="policy-card lp-policy-dark">
            <div class="policy-icon"><i class="fa-solid fa-car-side"></i></div>
            <div><h4>Easy Arrival</h4><p>Quick access, front-desk support, and straightforward booking verification.</p></div>
        </div>
        <div class="policy-card lp-policy-dark">
            <div class="policy-icon"><i class="fa-solid fa-mug-saucer"></i></div>
            <div><h4>Morning Ready</h4><p>Breakfast-friendly timing, simple service, and a relaxed start to the day.</p></div>
        </div>
    </div>
</section>

<!-- ROOMS SECTION -->
<section class="section-pad rooms-section lp-dark-section lp-rooms-dark" id="rooms" style="background:linear-gradient(180deg,rgba(10,10,10,.6) 0%,rgba(17,17,17,.5) 100%),url('https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=1400&q=80') center/cover no-repeat fixed">
    <div class="rooms-header">
        <div>
            <span class="section-label">Available Rooms</span>
            <h2 class="section-title">Choose your accommodation</h2>
        </div>
        <div class="rooms-count">
            Showing <span id="visible-count">{{ $rooms->count() }}</span> of {{ $rooms->count() }} rooms
        </div>
    </div>

    <div class="rooms-grid" id="rooms-grid">
        @forelse($rooms as $index => $room)
        @php
            $typeName  = strtolower($room->roomType->name ?? 'default');
            $typeSlug  = Str::slug($room->roomType->name ?? 'default');
            $price     = $room->roomType->base_price ?? 0;
            $maxOcc    = $room->roomType->max_occupancy ?? 1;
            $desc      = $room->roomType->description ?? 'A thoughtfully appointed room awaiting your arrival.';

            $fallbackClass = 'fallback-default';
            $emoji = '🏨';
            if (str_contains($typeName, 'presidential'))  { $emoji = '👑'; $fallbackClass = 'fallback-suite'; }
            elseif (str_contains($typeName, 'executive'))  { $emoji = '🛎️'; $fallbackClass = 'fallback-suite'; }
            elseif (str_contains($typeName, 'junior'))     { $emoji = '🛋️'; $fallbackClass = 'fallback-suite'; }
            elseif (str_contains($typeName, 'deluxe'))     { $emoji = '🏩'; $fallbackClass = 'fallback-deluxe'; }
            elseif (str_contains($typeName, 'superior'))   { $emoji = '⭐'; $fallbackClass = 'fallback-deluxe'; }
            elseif (str_contains($typeName, 'family'))     { $emoji = '👨‍👩‍👧‍👦'; $fallbackClass = 'fallback-family'; }
            elseif (str_contains($typeName, 'garden'))     { $emoji = '🌿'; $fallbackClass = 'fallback-family'; }
            elseif (str_contains($typeName, 'twin'))       { $emoji = '🛏️'; $fallbackClass = 'fallback-classic'; }
            elseif (str_contains($typeName, 'standard single')) { $emoji = '🛌'; $fallbackClass = 'fallback-classic'; }
            elseif (str_contains($typeName, 'standard'))   { $emoji = '🛏️'; $fallbackClass = 'fallback-classic'; }

            $amenityMap = [
                'presidential' => [['fa-hot-tub-person','Jacuzzi'],['fa-elevator','Private Lift'],['fa-wifi','Free WiFi'],['fa-champagne-glasses','Bar'],['fa-kitchen-set','Chef Kitchen'],['fa-music','Grand Piano']],
                'executive'    => [['fa-wifi','Free WiFi'],['fa-concierge-bell','Butler'],['fa-couch','Living Room'],['fa-martini-glass','Minibar'],['fa-headset','Executive Lounge']],
                'junior'       => [['fa-wifi','Free WiFi'],['fa-mug-hot','Espresso'],['fa-eye','City View'],['fa-snowflake','A/C'],['fa-couch','Seating Area']],
                'deluxe'       => [['fa-wifi','Free WiFi'],['fa-tv','Smart TV'],['fa-martini-glass','Minibar'],['fa-snowflake','A/C'],['fa-eye','City View']],
                'superior'     => [['fa-wifi','Free WiFi'],['fa-briefcase','Work Desk'],['fa-tv','TV'],['fa-snowflake','A/C'],['fa-eye','Partial View']],
                'family'       => [['fa-wifi','Free WiFi'],['fa-children','Kid Friendly'],['fa-couch','Sofa Bed'],['fa-snowflake','A/C'],['fa-puzzle-piece','Play Corner']],
                'garden'       => [['fa-wifi','Free WiFi'],['fa-tree','Garden View'],['fa-shower','Rain Shower'],['fa-book','Reading Nook'],['fa-leaf','Natural Decor']],
                'twin'         => [['fa-wifi','Free WiFi'],['fa-briefcase','Work Desk'],['fa-tv','TV'],['fa-snowflake','A/C'],['fa-bed','2 Single Beds']],
                'standard single' => [['fa-wifi','Free WiFi'],['fa-briefcase','Work Desk'],['fa-tv','TV'],['fa-snowflake','A/C']],
                'standard'     => [['fa-wifi','Free WiFi'],['fa-tv','TV'],['fa-snowflake','A/C'],['fa-bath','Private Bath']],
            ];
            $amenities = collect($amenityMap)->first(fn($v,$k) => str_contains($typeName,$k))
                       ?? [['fa-wifi','Free WiFi'],['fa-snowflake','A/C'],['fa-bath','Private Bath']];
        @endphp

        <div class="room-card" data-type="{{ $typeSlug }}" style="animation-delay:{{ ($index % 6) * 80 }}ms">
            <div class="room-photo">
                @php
                    $photoSrc = $room->image
                        ? Storage::url($room->image)
                        : ($room->roomType->image ? Storage::url($room->roomType->image) : null);
                @endphp
                @if($photoSrc)
                    <img src="{{ $photoSrc }}" alt="Room {{ $room->room_number }} — {{ $room->roomType->name ?? '' }}" loading="lazy">
                @else
                    <div class="room-photo-fallback {{ $fallbackClass }}"><span>{{ $emoji }}</span></div>
                @endif
                <div class="room-photo-overlay"></div>
                @php
                    $roomStatus = strtolower($room->status ?? 'available');
                    $statusLabel = ucfirst($roomStatus);
                @endphp
                <div class="room-photo-badge"><div class="room-status-dot" style="background: {{ $roomStatus === 'available' ? '#10b981' : ($roomStatus === 'occupied' ? '#f59e0b' : '#f87171') }}"></div> {{ $statusLabel }}</div>
                <div class="room-photo-price">₱{{ number_format($price, 0) }} <span>/ night</span></div>
            </div>
            <div class="room-body">
                <div class="room-type-tag"><i class="fa-solid fa-tag"></i> {{ $room->roomType->name ?? 'Room' }}</div>
                <h3 class="room-name">Room {{ $room->room_number }}</h3>
                <p class="room-desc">{{ $desc }}</p>
                <div class="room-amenities">
                    @foreach($amenities as $am)
                    <span class="amenity"><i class="fa-solid fa-{{ $am[0] }}"></i> {{ $am[1] }}</span>
                    @endforeach
                    <span class="amenity"><i class="fa-solid fa-layer-group"></i> Floor {{ $room->floor }}</span>
                </div>
                <div class="room-footer">
                    <div class="room-cap"><i class="fa-solid fa-users"></i> Up to {{ $maxOcc }} {{ $maxOcc === 1 ? 'guest' : 'guests' }}</div>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('bookings.create') }}" class="btn-book"><i class="fa-solid fa-calendar-plus"></i> Book</a>
                        @else
                            <a href="{{ route('room.view', $room) }}" class="btn-book"><i class="fa-solid fa-eye"></i> View</a>
                        @endif
                    @else
                        <a href="{{ route('room.view', $room) }}" class="btn-book"><i class="fa-solid fa-eye"></i> View</a>
                    @endauth
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-state-icon">🏨</div>
            <h3>No rooms available right now</h3>
            <p>Please check back soon — we update availability daily.</p>
        </div>
        @endforelse
    </div>
</section>

<!-- QUOTE -->
<div class="quote-strip lp-quote-dark">
    <div class="quote-bg">"</div>
    <p class="quote-text">"Every room tells a story — <em>yours begins here.</em>"</p>
    <p class="quote-attr">— InnKeep Hotel</p>
</div>

<!-- TESTIMONIALS -->
<section class="section-pad testimonials-section lp-dark-section" id="testimonials" style="background:linear-gradient(180deg,rgba(10,10,10,.55) 0%,rgba(17,17,17,.5) 100%),url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1400&q=80') center/cover no-repeat fixed">
    <span class="section-label">Guest Reviews</span>
    <h2 class="section-title">What our guests say</h2>
    <p class="section-sub">Real experiences from travelers who chose InnKeep for their stay.</p>
    <div class="testimonials-grid">
        <div class="testimonial-card lp-testimonial-dark">
            <div class="testimonial-quote">"</div>
            <div class="testimonial-stars">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p class="testimonial-text">Absolutely stunning hotel. The Deluxe Room exceeded our expectations — the city views from the floor-to-ceiling windows were breathtaking. Staff went above and beyond.</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">MR</div>
                <div><div class="testimonial-name">Maria Reyes</div><div class="testimonial-meta">Stayed in Deluxe Room · December 2025</div></div>
            </div>
        </div>
        <div class="testimonial-card lp-testimonial-dark">
            <div class="testimonial-quote">"</div>
            <div class="testimonial-stars">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p class="testimonial-text">Perfect for our family vacation. The Family Room was spacious, the kids loved the play corner, and the pool was fantastic. Will definitely come back!</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">JC</div>
                <div><div class="testimonial-name">Jun Carlos</div><div class="testimonial-meta">Stayed in Family Room · January 2026</div></div>
            </div>
        </div>
        <div class="testimonial-card lp-testimonial-dark">
            <div class="testimonial-quote">"</div>
            <div class="testimonial-stars">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
            </div>
            <p class="testimonial-text">The Executive Suite was worth every peso. Butler service was impeccable, the executive lounge access was a great perk for business meetings. Highly recommended.</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">AS</div>
                <div><div class="testimonial-name">Anna Santos</div><div class="testimonial-meta">Stayed in Executive Suite · November 2025</div></div>
            </div>
        </div>
    </div>
</section>

<!-- POLICIES -->
<section class="section-pad lp-dark-section" id="policies" style="background:linear-gradient(180deg,rgba(10,10,10,.6) 0%,rgba(17,17,17,.5) 100%),url('https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1400&q=80') center/cover no-repeat fixed">
    <span class="section-label">Hotel Policies</span>
    <h2 class="section-title">Good to know</h2>
    <p class="section-sub">Important information to make your stay smooth and hassle-free.</p>
    <div class="policies-grid">
        <div class="policy-card lp-policy-dark">
            <div class="policy-icon"><i class="fa-solid fa-clock"></i></div>
            <div><h4>Check-in & Check-out</h4><p>Check-in: 2:00 PM &nbsp;|&nbsp; Check-out: 12:00 NN. Early check-in and late check-out available upon request (subject to availability).</p></div>
        </div>
        <div class="policy-card lp-policy-dark">
            <div class="policy-icon"><i class="fa-solid fa-ban"></i></div>
            <div><h4>Cancellation Policy</h4><p>Free cancellation up to 48 hours before check-in. Cancellations within 48 hours will be charged one night's stay.</p></div>
        </div>
        <div class="policy-card lp-policy-dark">
            <div class="policy-icon"><i class="fa-solid fa-child-reaching"></i></div>
            <div><h4>Children & Extra Beds</h4><p>Children under 6 stay free when using existing beds. Extra beds available for ₱800/night (subject to availability).</p></div>
        </div>
        <div class="policy-card lp-policy-dark">
            <div class="policy-icon"><i class="fa-solid fa-paw"></i></div>
            <div><h4>Pet Policy</h4><p>Pets are welcome in designated pet-friendly rooms. A ₱1,500 cleaning fee applies. Maximum 2 pets per room.</p></div>
        </div>
        <div class="policy-card lp-policy-dark">
            <div class="policy-icon"><i class="fa-solid fa-id-card"></i></div>
            <div><h4>Valid ID Required</h4><p>A valid government-issued photo ID is required at check-in. The name on the ID must match the reservation.</p></div>
        </div>
        <div class="policy-card lp-policy-dark">
            <div class="policy-icon"><i class="fa-solid fa-smoking-ban"></i></div>
            <div><h4>Non-Smoking Property</h4><p>InnKeep is a 100% non-smoking property. Designated smoking areas are available outside the main entrance.</p></div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="section-pad lp-contact-dark lp-dark-section" id="contact" style="background:linear-gradient(180deg,rgba(10,10,10,.6) 0%,rgba(17,17,17,.5) 100%),url('https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=1400&q=80') center/cover no-repeat fixed">
    <span class="section-label">Get in Touch</span>
    <h2 class="section-title">Contact us</h2>
    <p class="section-sub">Our team is ready to assist you with reservations, inquiries, and special requests.</p>
    <div class="contact-grid">
        <div class="contact-card">
            <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
            <h4>Address</h4>
            <p>123 Hotel Avenue, Business District<br>Metro Manila, Philippines 1234</p>
        </div>
        <div class="contact-card">
            <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
            <h4>Phone</h4>
            <p><a href="tel:+63281234567">+63 (2) 8123-4567</a></p>
            <p>Available 24/7</p>
        </div>
        <div class="contact-card">
            <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
            <h4>Email</h4>
            <p><a href="mailto:reservations@innkeep.com">reservations@innkeep.com</a></p>
            <p>We respond within 2 hours</p>
        </div>
        <div class="contact-card">
            <div class="contact-icon"><i class="fa-solid fa-clock"></i></div>
            <h4>Front Desk Hours</h4>
            <p>Open 24 hours, 7 days a week<br>Concierge: 6:00 AM – 12:00 MN</p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="lp-footer-dark">
    <div class="footer-top">
        <div>
            <div class="footer-brand"><div class="footer-brand-icon"><i class="fa-solid fa-hotel"></i></div> InnKeep</div>
            <p class="footer-desc">An elegant boutique hotel in the heart of the city, offering personalized service and world-class accommodations since 2014.</p>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="#amenities">Amenities</a>
            <a href="#rooms">Our Rooms</a>
            <a href="#policies">Policies</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="footer-col">
            <h4>Guest Services</h4>
            <a href="#">Room Service</a>
            <a href="#">Spa Booking</a>
            <a href="#">Airport Transfer</a>
            <a href="#">Tour Assistance</a>
        </div>
        <div class="footer-col">
            <h4>Account</h4>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('profile.edit') }}">My Profile</a>
                <a href="{{ route('booking.wizard.welcome') }}">Book a Room</a>
            @else
                <a href="{{ route('login') }}">Sign In</a>
                <a href="{{ route('register') }}">Create Account</a>
                <a href="{{ route('booking.wizard.welcome') }}">Book a Room</a>
            @endauth
        </div>
    </div>
    <div class="footer-bottom">
        <p class="footer-copy">&copy; {{ date('Y') }} InnKeep Hotel. All rights reserved.</p>
        <div class="footer-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="{{ route('welcome') }}">Home</a>
        </div>
    </div>
</footer>

<script>
const nav = document.getElementById('nav');
window.addEventListener('scroll', () => { nav.classList.toggle('scrolled', window.scrollY > 40); }, { passive: true });

const pills = document.querySelectorAll('.filter-pill');
const cards = document.querySelectorAll('.room-card');
const countEl = document.getElementById('visible-count');
pills.forEach(pill => {
    pill.addEventListener('click', () => {
        pills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        const filter = pill.dataset.filter;
        let visible = 0;
        cards.forEach(card => {
            const show = filter === 'all' || card.dataset.type === filter;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        countEl.textContent = visible;
    });
});

const observer = new IntersectionObserver(entries => {
    entries.forEach(en => {
        if (en.isIntersecting) { en.target.style.opacity = '1'; en.target.style.transform = 'translateY(0)'; observer.unobserve(en.target); }
    });
}, { threshold: 0.06 });
cards.forEach(card => {
    card.style.opacity = '0'; card.style.transform = 'translateY(28px)';
    card.style.transition = 'opacity .6s ease, transform .6s ease';
    observer.observe(card);
});
</script>
</body>
</html>
