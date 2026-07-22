<style>
/* ════════════════════════════════════════════
   INNKEEP WIZARD — HOTEL BOOKING FLOW
   Professional hotel booking design
════════════════════════════════════════════ */

/* ── Page ── */
.wiz-page {
    max-width: 880px;
    margin: 0 auto;
    padding: 12px 16px 80px;
}

/* ── Stepper ── */
.wiz-stepper {
    margin-bottom: 32px;
}
.wiz-stepper-inner {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
}
.wiz-stepper-step {
    display: flex;
    align-items: center;
    gap: 10px;
    opacity: .35;
    transition: opacity .3s;
}
.wiz-stepper-step.active,
.wiz-stepper-step.done { opacity: 1; }
.wiz-stepper-indicator {
    width: 36px; height: 36px;
    border-radius: 50%;
    border: 2px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    font-size: .82rem; font-weight: 700;
    color: var(--text-muted);
    background: var(--bg-secondary);
    flex-shrink: 0;
    transition: all .3s;
}
.wiz-stepper-step.active .wiz-stepper-indicator {
    border-color: var(--gold);
    background: var(--gold);
    color: #fff;
    box-shadow: 0 0 0 4px rgba(184,154,46,.15);
}
.wiz-stepper-step.done .wiz-stepper-indicator {
    border-color: #059669;
    background: #059669;
    color: #fff;
}
.wiz-stepper-text {
    display: flex;
    flex-direction: column;
    gap: 1px;
}
.wiz-stepper-num {
    font-size: .62rem;
    text-transform: uppercase;
    letter-spacing: .12em;
    color: var(--text-faint);
    font-weight: 600;
}
.wiz-stepper-label {
    font-size: .82rem;
    font-weight: 600;
    color: var(--text-muted);
    white-space: nowrap;
}
.wiz-stepper-step.active .wiz-stepper-label { color: var(--gold); font-weight: 700; }
.wiz-stepper-step.done .wiz-stepper-label { color: #059669; }
.wiz-stepper-connector {
    flex: 1;
    height: 2px;
    background: var(--border);
    margin: 0 16px;
    min-width: 32px;
    max-width: 80px;
    transition: background .3s;
}
.wiz-stepper-connector.done { background: #059669; }

/* ── Card ── */
.wiz-card {
    background: var(--bg-primary);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl, 16px);
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,.04);
}
.wiz-card-hero {
    position: relative;
    padding: 40px 40px 32px;
    background: linear-gradient(165deg, #1A1814 0%, #2C2820 60%, #3D3528 100%);
    overflow: hidden;
}
.wiz-card-hero::before {
    content: '';
    position: absolute;
    top: -80px; right: -60px;
    width: 280px; height: 280px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(184,154,46,.12) 0%, transparent 70%);
    pointer-events: none;
}
.wiz-card-hero::after {
    content: '';
    position: absolute;
    bottom: -40px; left: -30px;
    width: 160px; height: 160px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(184,154,46,.06) 0%, transparent 70%);
    pointer-events: none;
}
.wiz-hero-eyebrow {
    font-size: .72rem;
    text-transform: uppercase;
    letter-spacing: .18em;
    color: rgba(184,154,46,.7);
    font-weight: 600;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.wiz-hero-eyebrow::before {
    content: '';
    width: 24px; height: 2px;
    background: var(--gold);
    border-radius: 2px;
}
.wiz-hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.6rem,3vw,2.1rem);
    color: #fff;
    margin-bottom: 8px;
    line-height: 1.2;
    font-weight: 700;
}
.wiz-hero-sub {
    font-size: .92rem;
    color: rgba(255,255,255,.55);
    line-height: 1.6;
    margin: 0;
}
.wiz-hero-sub strong { color: rgba(255,255,255,.85); }

/* Card body */
.wiz-card-body { padding: 32px 40px; }

/* ── Fields ── */
.wiz-field { margin-bottom: 24px; }
.wiz-field:last-child { margin-bottom: 0; }
.wiz-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: .75rem;
    letter-spacing: .1em;
    font-weight: 600;
    color: var(--text-secondary);
    margin-bottom: 8px;
    text-transform: uppercase;
}
.wiz-optional {
    font-weight: 400;
    letter-spacing: .02em;
    text-transform: none;
    font-size: .75rem;
    color: var(--text-muted);
}
.wiz-hint { display: block; font-size: .8rem; color: var(--text-muted); margin-top: 6px; }
.wiz-err  { display: block; font-size: .8rem; color: var(--danger); margin-top: 4px; }
.wiz-required { color: #DC2626; font-weight: 700; margin-left: 2px; }

.wiz-input {
    width: 100%;
    background: var(--bg-primary);
    border: 1px solid var(--border);
    border-radius: var(--radius, 8px);
    padding: 14px 16px;
    color: var(--text-primary);
    font-family: 'Inter', sans-serif;
    font-size: .95rem;
    transition: border-color .2s, box-shadow .2s, background .2s;
    -webkit-appearance: none;
}
.wiz-input:focus {
    outline: none;
    border-color: var(--gold);
    background: var(--bg-primary);
    box-shadow: 0 0 0 3px rgba(184,154,46,.12);
}
.wiz-input::placeholder { color: var(--text-light); }
.wiz-input[readonly] { opacity: .6; cursor: not-allowed; background: var(--bg-tertiary); }
.wiz-mono { font-family: 'JetBrains Mono', monospace; letter-spacing: .05em; }

/* Two-column */
.wiz-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

/* Select */
.wiz-select-wrap { position: relative; }
.wiz-select { padding-right: 42px; cursor: pointer; appearance: none; }
.wiz-select optgroup {
    font-family: 'Inter', sans-serif;
    font-size: .82rem; font-weight: 700;
    color: var(--gold);
    background: var(--bg-secondary);
    padding: 8px 10px 4px;
    letter-spacing: .04em;
}
.wiz-select option {
    font-family: 'JetBrains Mono', monospace;
    font-size: .85rem; font-weight: 400;
    color: var(--text-primary);
    background: var(--surface);
    padding: 6px 10px 6px 20px;
}
.wiz-chevron {
    position: absolute; right: 14px; top: 50%;
    transform: translateY(-50%);
    pointer-events: none; color: var(--gold); display: flex;
}

/* Textarea */
.wiz-textarea { resize: vertical; min-height: 100px; }

/* Errors */
.wiz-errors {
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: var(--radius, 8px);
    padding: 14px 18px;
    margin-bottom: 24px;
    font-size: .88rem;
    color: var(--danger);
}
.wiz-errors p { margin: 4px 0; }

/* ── Card footer ── */
.wiz-card-footer {
    padding: 24px 40px 32px;
    border-top: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    gap: 16px;
    background: var(--bg-secondary);
}

/* Submit button */
.wiz-btn-primary {
    width: 100%;
    padding: 16px 28px;
    background: linear-gradient(135deg, var(--gold), #8B6914);
    color: white;
    border: none;
    border-radius: var(--radius, 8px);
    font-family: 'Inter', sans-serif;
    font-size: .88rem;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(184,154,46,.28);
    transition: all .25s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-decoration: none;
}
.wiz-btn-primary:hover {
    background: linear-gradient(135deg, #8B6914, var(--gold));
    box-shadow: 0 6px 20px rgba(184,154,46,.38);
    transform: translateY(-2px);
    color: white;
}
.wiz-btn-primary:active { transform: translateY(0); }
.wiz-btn-primary:disabled {
    opacity: .45;
    cursor: not-allowed;
    transform: none !important;
    box-shadow: none !important;
}

.wiz-back-link {
    text-align: center;
    font-size: .85rem;
}
.wiz-back-link a {
    color: var(--text-muted);
    transition: color .2s;
    font-weight: 500;
}
.wiz-back-link a:hover { color: var(--gold); }

/* ── Date pills ── */
.wiz-date-pills {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    gap: 0;
    margin-bottom: 20px;
}
.wiz-date-pill {
    padding: 18px 20px;
    background: var(--bg-secondary);
    border: 1.5px solid var(--border);
    text-align: center;
    transition: border-color .2s, background .2s;
}
.wiz-date-pill:first-child {
    border-radius: var(--radius, 8px) 0 0 var(--radius, 8px);
    border-right: none;
}
.wiz-date-pill:last-child {
    border-radius: 0 var(--radius, 8px) var(--radius, 8px) 0;
    border-left: none;
}
.wiz-date-pill.has-date {
    border-color: var(--gold);
    background: rgba(184,154,46,.04);
}
.wiz-date-pill small {
    display: block;
    font-size: .65rem;
    text-transform: uppercase;
    letter-spacing: .12em;
    color: var(--text-muted);
    font-weight: 600;
    margin-bottom: 4px;
}
.wiz-date-pill span {
    font-family: 'JetBrains Mono', monospace;
    font-size: .92rem;
    font-weight: 600;
    color: var(--text-primary);
}
.wiz-date-pill.has-date span { color: var(--gold); }
.wiz-date-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 12px;
    background: var(--bg-secondary);
    border-top: 1.5px solid var(--border);
    border-bottom: 1.5px solid var(--border);
    color: var(--text-faint);
}

/* ── Guest stepper ── */
.wiz-stepper-group {
    display: flex;
    align-items: stretch;
    background: var(--bg-primary);
    border: 1px solid var(--border);
    border-radius: var(--radius, 8px);
    overflow: hidden;
    transition: border-color .2s, box-shadow .2s;
    max-width: 240px;
}
.wiz-stepper-group:focus-within {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(184,154,46,.12);
}
.wiz-stepper-btn {
    width: 52px;
    background: var(--bg-tertiary);
    border: none;
    color: var(--text-secondary);
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    transition: background .2s, color .2s;
    font-family: inherit;
    font-size: 1.2rem; font-weight: 700;
}
.wiz-stepper-btn:first-child { border-right: 1px solid var(--border); }
.wiz-stepper-btn:last-child { border-left: 1px solid var(--border); }
.wiz-stepper-btn:hover:not(:disabled) { background: var(--bg-secondary); color: var(--gold); }
.wiz-stepper-btn:disabled { opacity: .35; cursor: not-allowed; }
.wiz-stepper-val {
    flex: 1;
    background: transparent;
    border: none;
    text-align: center;
    font-family: 'JetBrains Mono', monospace;
    font-size: 1.3rem; font-weight: 700;
    color: var(--text-primary);
    padding: 14px 8px;
    -moz-appearance: textfield;
}
.wiz-stepper-val::-webkit-outer-spin-button,
.wiz-stepper-val::-webkit-inner-spin-button { -webkit-appearance: none; }

/* ── Booking type toggle ── */
.wiz-type-toggle {
    display: flex;
    background: var(--bg-secondary);
    border: 1.5px solid var(--border);
    border-radius: 100px;
    padding: 4px;
    gap: 4px;
    margin-bottom: 8px;
}
.wiz-type-toggle input { display: none; }
.wiz-type-toggle label {
    flex: 1;
    padding: 12px 16px;
    border-radius: 100px;
    text-align: center;
    cursor: pointer;
    transition: all .25s;
    font-size: .85rem;
    font-weight: 600;
    color: var(--text-muted);
}
.wiz-type-toggle label:hover { color: var(--text-primary); }
.wiz-type-toggle input:checked + label {
    background: var(--gold);
    color: #fff;
    box-shadow: 0 2px 8px rgba(184,154,46,.25);
}
.wiz-type-hint {
    font-size: .78rem;
    color: var(--text-muted);
    margin-top: 8px;
}

/* ── Price summary bar ── */
.wiz-price-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    background: var(--bg-secondary);
    border: 1.5px solid var(--border);
    border-radius: var(--radius, 8px);
    padding: 18px 22px;
}
.wiz-price-bar-left {
    font-size: .88rem;
    color: var(--text-secondary);
    font-weight: 500;
}
.wiz-price-bar-left span { font-weight: 700; }
.wiz-price-bar-total {
    font-family: 'Playfair Display', serif;
    font-size: 1.7rem;
    color: var(--gold);
    font-weight: 700;
    white-space: nowrap;
}

/* ── Calendar ── */
.wiz-cal-wrap {
    background: var(--bg-primary);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg, 12px);
    padding: 16px;
    box-shadow: var(--shadow-sm);
}
.wiz-cal-legend {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}
.wiz-cal-leg-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: .72rem;
    color: var(--text-muted);
    font-family: 'JetBrains Mono', monospace;
    font-weight: 500;
}
.wiz-cal-leg-dot {
    width: 10px; height: 10px;
    border-radius: 3px;
    flex-shrink: 0;
}
.wiz-cal-clear {
    margin-left: auto;
    font-size: .72rem;
    color: var(--text-muted);
    background: transparent;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm, 6px);
    padding: 5px 14px;
    cursor: pointer;
    transition: .2s;
    font-family: 'Inter', sans-serif;
    font-weight: 500;
}
.wiz-cal-clear:hover { border-color: var(--gold); color: var(--gold); }

#wiz-calendar .fc {
    --fc-border-color: var(--border-soft, #E8E5DE);
    --fc-today-bg-color: var(--bg-secondary);
    --fc-page-bg-color: transparent;
    --fc-neutral-bg-color: var(--bg-secondary);
    --fc-event-border-color: transparent;
    font-family: 'JetBrains Mono', monospace;
    font-size: .85rem;
}
#wiz-calendar .fc-toolbar { padding: 0 4px; margin-bottom: 16px; }
#wiz-calendar .fc-toolbar-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem; font-weight: 700;
    color: var(--text-primary);
}
#wiz-calendar .fc-button {
    background: var(--bg-secondary) !important;
    border: 1px solid var(--border) !important;
    color: var(--text-secondary) !important;
    font-family: 'Inter', sans-serif !important;
    font-size: .82rem !important;
    font-weight: 500;
    border-radius: var(--radius-sm, 6px) !important;
    padding: 8px 14px !important;
    transition: .2s ease !important;
}
#wiz-calendar .fc-button:hover {
    background: var(--surface, #fff) !important;
    color: var(--gold) !important;
    border-color: var(--gold) !important;
}
#wiz-calendar .fc-button-active {
    background: var(--gold) !important;
    border-color: var(--gold) !important;
    color: #fff !important;
}
#wiz-calendar .fc-button:focus { box-shadow: none !important; }
#wiz-calendar .fc-col-header-cell { padding: 8px 0; border-bottom: 1px solid var(--border-soft, #E8E5DE) !important; }
#wiz-calendar .fc-col-header-cell-cushion {
    color: var(--text-muted);
    text-decoration: none;
    font-size: .70rem;
    text-transform: uppercase;
    letter-spacing: .1em;
    padding: 6px 0;
    font-weight: 600;
}
#wiz-calendar .fc-daygrid-day {
    border: 1px solid transparent !important;
    border-radius: var(--radius-sm, 6px) !important;
    padding: 2px;
    transition: .2s ease;
}
#wiz-calendar .fc-daygrid-day:hover {
    background: var(--bg-secondary) !important;
    border-color: var(--border) !important;
}
#wiz-calendar .fc-daygrid-day-number {
    color: var(--text-secondary);
    text-decoration: none;
    font-size: .875rem;
    padding: 8px 10px;
    border-radius: var(--radius-sm, 6px);
    transition: .2s ease;
    display: block;
    text-align: center;
}
#wiz-calendar .fc-daygrid-day:hover .fc-daygrid-day-number { color: var(--text-primary); }
#wiz-calendar .fc-daygrid-day.fc-day-today { background: var(--bg-secondary) !important; }
#wiz-calendar .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
    color: var(--gold); font-weight: 700;
    background: var(--surface, #fff);
    border-radius: var(--radius-sm, 6px);
}
#wiz-calendar .fc-daygrid-day.cal-sel-start,
#wiz-calendar .fc-daygrid-day.cal-sel-end {
    background: var(--gold) !important;
    border-color: var(--gold) !important;
}
#wiz-calendar .fc-daygrid-day.cal-sel-start .fc-daygrid-day-number,
#wiz-calendar .fc-daygrid-day.cal-sel-end .fc-daygrid-day-number {
    color: #fff !important; font-weight: 700;
    background: var(--gold);
    border-radius: var(--radius-sm, 6px);
}
#wiz-calendar .fc-daygrid-day.cal-sel-range {
    background: rgba(184,154,46,.1) !important;
    border-color: rgba(184,154,46,.25) !important;
}
#wiz-calendar .fc-daygrid-day.past-date { opacity: .3; cursor: not-allowed !important; }
#wiz-calendar .fc-daygrid-day.past-date:hover { background: transparent !important; border-color: transparent !important; }
#wiz-calendar .fc-daygrid-day.cal-booked {
    background: rgba(220,38,38,.07) !important;
    border-color: rgba(220,38,38,.15) !important;
}
#wiz-calendar .fc-daygrid-day.cal-booked .fc-daygrid-day-number { color: #991b1b !important; }
#wiz-calendar .fc-daygrid-day.cal-booked::after {
    content: 'BOOKED';
    position: absolute;
    bottom: 2px; left: 50%;
    transform: translateX(-50%);
    font-size: .42rem;
    font-family: 'Inter', sans-serif;
    font-weight: 700;
    letter-spacing: .08em;
    color: rgba(185,28,28,.45);
    pointer-events: none;
    white-space: nowrap;
}
#wiz-calendar .fc-event {
    border-radius: var(--radius-sm, 6px) !important;
    border: none !important;
    padding: 2px 6px !important;
    font-size: .65rem !important;
    font-family: 'JetBrains Mono', monospace !important;
    cursor: default;
}
#wiz-calendar .fc-event.ev-booked {
    background: rgba(220,38,38,.15) !important;
    color: #991b1b !important;
    border-left: 2px solid rgba(220,38,38,.4) !important;
}
#wiz-calendar .fc-event.ev-user-sel {
    background: rgba(184,154,46,.18) !important;
    color: #92400e !important;
    border-left: 2px solid rgba(184,154,46,.5) !important;
}
#wiz-calendar .fc-daygrid-event-harness { margin-top: 2px; }

/* ── Room cards grid ── */
.wiz-room-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 16px;
}
.wiz-room-card {
    position: relative;
    border: 2px solid var(--border);
    border-radius: var(--radius-lg, 12px);
    overflow: hidden;
    cursor: pointer;
    transition: all .3s ease;
    background: var(--bg-primary);
}
.wiz-room-card:hover {
    border-color: var(--gold);
    box-shadow: 0 8px 24px rgba(184,154,46,.1);
    transform: translateY(-3px);
}
.wiz-room-card.selected {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(184,154,46,.15), 0 8px 24px rgba(184,154,46,.12);
}
.wiz-room-card.unavailable {
    cursor: not-allowed;
    opacity: .55;
}
.wiz-room-card.unavailable:hover {
    transform: none;
    box-shadow: none;
    border-color: var(--border);
}
.wiz-room-card.selected::after {
    content: '';
    position: absolute;
    top: 12px; right: 12px;
    width: 28px; height: 28px;
    border-radius: 50%;
    background: var(--gold);
    display: flex; align-items: center; justify-content: center;
    z-index: 2;
    background-image: url("data:image/svg+xml,%3Csvg width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3' stroke-linecap='round' stroke-linejoin='round' xmlns='http://www.w3.org/2000/svg'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
}
.wiz-room-card input { display: none; }
.wiz-room-img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    display: block;
    background: var(--bg-tertiary);
}
.wiz-room-img-placeholder {
    width: 100%;
    height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--bg-secondary), var(--bg-tertiary));
    color: var(--text-faint);
    font-size: 2rem;
}
.wiz-room-card-body {
    padding: 16px 18px;
}
.wiz-room-card-type {
    font-size: .68rem;
    text-transform: uppercase;
    letter-spacing: .12em;
    color: var(--gold);
    font-weight: 700;
    margin-bottom: 4px;
}
.wiz-room-card-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 10px;
}
.wiz-room-card-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    margin-bottom: 10px;
}
.wiz-room-card-status::before {
    content: '';
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}
.wiz-room-card-status.status-available { color: #10b981; }
.wiz-room-card-status.status-booked { color: #f59e0b; }
.wiz-room-card-meta {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 12px;
}
.wiz-room-card-meta-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: .75rem;
    color: var(--text-muted);
}
.wiz-room-card-meta-item i { font-size: .7rem; color: var(--text-faint); }
.wiz-room-card-price {
    display: flex;
    align-items: baseline;
    gap: 4px;
    padding-top: 12px;
    border-top: 1px solid var(--border);
}
.wiz-room-card-price .amt {
    font-family: 'JetBrains Mono', monospace;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--gold);
}
.wiz-room-card-price .per {
    font-size: .72rem;
    color: var(--text-muted);
}

/* ── Room info strip (for step 2 if needed) ── */
.wiz-room-info {
    display: none;
    margin-top: 12px;
    padding: 14px 18px;
    background: var(--bg-tertiary);
    border: 1px solid var(--border);
    border-radius: var(--radius, 8px);
    gap: 24px;
}
.wiz-room-info.visible { display: flex; flex-wrap: wrap; align-items: center; }
.wiz-ri-item { display: flex; flex-direction: column; gap: 4px; }
.wiz-ri-label { font-size: .7rem; letter-spacing: .1em; text-transform: uppercase; color: var(--text-muted); font-weight: 600; }
.wiz-ri-val   { font-size: .9rem; color: var(--text-primary); font-weight: 600; }
.wiz-ri-val.gold { color: var(--gold); font-family: 'JetBrains Mono', monospace; }

/* ── Review section ── */
.wiz-review-section {
    background: var(--bg-secondary);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg, 12px);
    padding: 24px;
    margin-bottom: 20px;
}
.wiz-review-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}
.wiz-review-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    background: rgba(184,154,46,.08);
    border: 1px solid rgba(184,154,46,.15);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold);
    font-size: 1rem;
    flex-shrink: 0;
}
.wiz-review-title {
    font-size: .95rem;
    font-weight: 700;
    color: var(--text-primary);
}
.wiz-review-sub {
    font-size: .78rem;
    color: var(--text-muted);
    margin-top: 1px;
}

/* Review grid */
.wiz-review-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: var(--border);
    border: 1px solid var(--border);
    border-radius: var(--radius, 8px);
    overflow: hidden;
}
.wiz-review-cell {
    background: var(--bg-primary);
    padding: 14px 18px;
}
.wiz-review-cell .lbl {
    font-size: .60rem;
    text-transform: uppercase;
    letter-spacing: .16em;
    color: var(--text-faint);
    font-weight: 700;
    margin-bottom: 4px;
}
.wiz-review-cell .val {
    font-size: .90rem;
    color: var(--text-primary);
    font-weight: 500;
}
.wiz-review-cell .val.mono {
    font-family: 'JetBrains Mono', monospace;
    font-weight: 600;
}
.wiz-review-cell .val.gold { color: var(--gold); font-weight: 700; }

/* Total bar */
.wiz-total-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 22px;
    background: linear-gradient(135deg, var(--gold), #8B6914);
    border-radius: var(--radius, 8px);
    margin-top: 4px;
}
.wiz-total-bar .lbl {
    font-size: .82rem;
    color: rgba(255,255,255,.8);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .06em;
}
.wiz-total-bar .amt {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: #fff;
    font-weight: 700;
}

/* ── Payment methods ── */
.wiz-pay-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 10px;
}
.wiz-pay-opt { cursor: pointer; }
.wiz-pay-opt input { display: none; }
.wiz-pay-card {
    display: flex; align-items: center; gap: 12px;
    padding: 14px 16px;
    background: var(--bg-primary);
    border: 1.5px solid var(--border);
    border-radius: 10px;
    transition: all .2s ease;
}
.wiz-pay-opt input:checked + .wiz-pay-card {
    border-color: var(--gold);
    background: rgba(184,154,46,.04);
    box-shadow: 0 0 0 3px rgba(184,154,46,.1);
}
.wiz-pay-card:hover { border-color: var(--border-focus, #B8B2A8); }
.wiz-pay-card-icon {
    width: 38px; height: 38px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
.wiz-pay-card-name {
    font-size: .85rem; font-weight: 600;
    color: var(--text-primary);
}
.wiz-pay-card-desc {
    font-size: .70rem; color: var(--text-muted);
    margin-top: 1px;
}
.wiz-pay-details {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid var(--border);
}

/* ── Upload zone ── */
.wiz-upload-zone {
    position: relative;
    border: 2px dashed var(--border);
    border-radius: 12px;
    min-height: 160px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: border-color .2s, background .2s;
    overflow: hidden;
    background: var(--bg-secondary);
}
.wiz-upload-zone:hover, .wiz-upload-zone.dragover {
    border-color: var(--gold);
    background: rgba(184,154,46,.03);
}
.wiz-file-input {
    position: absolute; inset: 0;
    opacity: 0; cursor: pointer; width: 100%; height: 100%;
}
.wiz-upload-inner { text-align: center; pointer-events: none; padding: 28px 24px; }
.wiz-upload-icon { font-size: 2.2rem; color: var(--text-faint); margin-bottom: 12px; transition: color .2s; }
.wiz-upload-zone:hover .wiz-upload-icon { color: var(--gold); }
.wiz-upload-title { font-size: .9rem; color: var(--text-primary); font-weight: 600; margin-bottom: 4px; }
.wiz-upload-sub { font-size: .8rem; color: var(--text-muted); }
.wiz-upload-browse { color: var(--gold); font-weight: 700; }
.wiz-upload-hint { font-size: .68rem; color: var(--text-faint); margin-top: 8px; letter-spacing: .06em; }
.wiz-upload-preview { position: relative; width: 100%; }
.wiz-upload-preview img { width: 100%; max-height: 220px; object-fit: cover; display: block; }
.wiz-remove-btn {
    position: absolute; top: 10px; right: 10px;
    width: 30px; height: 30px; border-radius: 50%;
    background: rgba(0,0,0,.7); border: none; color: #fff;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-size: .8rem; transition: background .2s;
}
.wiz-remove-btn:hover { background: #c0392b; }
.wiz-preview-ok {
    position: absolute; bottom: 0; left: 0; right: 0;
    background: var(--bg-tertiary);
    padding: 10px 16px;
    font-size: .78rem; color: #16a34a;
    display: flex; align-items: center; gap: 8px;
    border-top: 1px solid var(--border);
}

/* Security note */
.wiz-security-note {
    display: flex; align-items: flex-start; gap: 12px;
    background: rgba(184,154,46,.04);
    border: 1px solid rgba(184,154,46,.12);
    border-radius: 8px;
    padding: 13px 16px;
    font-size: .82rem; color: var(--text-secondary); line-height: 1.5;
}
.wiz-security-note i { flex-shrink: 0; margin-top: 2px; color: var(--gold); }
.wiz-security-note strong { color: var(--gold); }

/* Walk-in notice */
.wiz-walkin-notice {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    background: rgba(5,150,105,.06);
    border: 1px solid rgba(5,150,105,.15);
    border-radius: 10px;
    margin-bottom: 20px;
}
.wiz-walkin-notice i { color: #059669; font-size: 1.1rem; margin-top: 2px; flex-shrink: 0; }
.wiz-walkin-notice strong { font-size: .88rem; color: #065F46; display: block; margin-bottom: 2px; }
.wiz-walkin-notice p { font-size: .8rem; color: #065F46; opacity: .85; margin: 0; line-height: 1.4; }

/* ── Responsive ── */
@media (max-width: 640px) {
    .wiz-card-hero, .wiz-card-body, .wiz-card-footer { padding-left: 24px; padding-right: 24px; }
    .wiz-row { grid-template-columns: 1fr; }
    .wiz-room-grid { grid-template-columns: 1fr; }
    .wiz-date-pills { grid-template-columns: 1fr; }
    .wiz-date-arrow { display: none; }
    .wiz-date-pill:first-child { border-radius: var(--radius, 8px) var(--radius, 8px) 0 0; border-right: 1.5px solid var(--border); border-bottom: none; }
    .wiz-date-pill:last-child { border-radius: 0 0 var(--radius, 8px) var(--radius, 8px); border-left: 1.5px solid var(--border); border-top: none; }
    .wiz-review-grid { grid-template-columns: 1fr; }
    .wiz-pay-grid { grid-template-columns: 1fr; }
    .wiz-stepper-text { display: none; }
    .wiz-stepper-connector { min-width: 20px; max-width: 40px; margin: 0 8px; }
    .wiz-price-bar { flex-direction: column; text-align: center; }
}
</style>
