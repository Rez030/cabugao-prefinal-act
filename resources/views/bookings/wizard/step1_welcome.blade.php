@extends('layouts.app')
@section('content')
@php
$steps = [
    1 => ['label' => 'Dates & Guests', 'active' => true,  'done' => false],
    2 => ['label' => 'Choose Room',     'active' => false, 'done' => false],
    3 => ['label' => 'Your Details',    'active' => false, 'done' => false],
    4 => ['label' => 'Review & Book',   'active' => false, 'done' => false],
];
$guestCapacity = (int) ($guestCapacity ?? 1);
@endphp
<div class="wiz-page">
    @include('bookings.wizard._stepper', compact('steps'))

    <div class="wiz-card">
        <div class="wiz-card-hero">
            <p class="wiz-hero-eyebrow">Step 1 of 4</p>
            <h1 class="wiz-hero-title">When are you staying?</h1>
            <p class="wiz-hero-sub">Pick your <strong>check-in</strong> and <strong>check-out</strong> dates, then tell us how many guests.</p>
        </div>

        <form method="POST" action="{{ route('booking.wizard.welcome.store') }}" id="wiz-step1-form">
        @csrf
        <div class="wiz-card-body">

            @if($errors->any())
                <div class="wiz-errors">
                    @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                </div>
            @endif

            {{-- Booking Type --}}
            <div class="wiz-field">
                <label class="wiz-label">Booking Type</label>
                <div class="wiz-type-toggle">
                    <input type="radio" name="type" id="type-reserve" value="reserve" checked>
                    <label for="type-reserve">
                        <i class="fa-solid fa-calendar-check" style="margin-right:4px"></i> Reserve
                    </label>
                    <input type="radio" name="type" id="type-walkin" value="walk_in">
                    <label for="type-walkin">
                        <i class="fa-solid fa-door-open" style="margin-right:4px"></i> Walk-in
                    </label>
                </div>
                <p class="wiz-type-hint" id="type-hint">Book in advance — your reservation will be reviewed by our team.</p>
            </div>

            {{-- Date display pills --}}
            <div class="wiz-field">
                <label class="wiz-label">Stay Dates</label>
                <div class="wiz-date-pills">
                    <div class="wiz-date-pill wiz-ci-pill" id="ci-pill">
                        <small>Check-in</small>
                        <span id="ci-display">Select date</span>
                    </div>
                    <div class="wiz-date-arrow">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </div>
                    <div class="wiz-date-pill wiz-co-pill" id="co-pill">
                        <small>Check-out</small>
                        <span id="co-display">Select date</span>
                    </div>
                </div>
                <input type="hidden" name="check_in_date" id="wiz-checkin" value="{{ old('check_in_date') }}">
                <input type="hidden" name="check_out_date" id="wiz-checkout" value="{{ old('check_out_date') }}">
            </div>

            {{-- Calendar --}}
            <div class="wiz-field">
                <div class="wiz-cal-legend">
                    <span class="wiz-cal-leg-item"><span class="wiz-cal-leg-dot" style="background:rgba(220,38,38,.18);border:1px solid rgba(220,38,38,.25);"></span> Booked</span>
                    <span class="wiz-cal-leg-item"><span class="wiz-cal-leg-dot" style="background:rgba(184,154,46,.2);border:1px solid rgba(184,154,46,.35);"></span> Your selection</span>
                    <button type="button" class="wiz-cal-clear" id="clear-dates">Clear dates</button>
                </div>
                <div class="wiz-cal-wrap">
                    <div id="wiz-calendar"></div>
                </div>
            </div>

            {{-- Guest count --}}
            <div class="wiz-field">
                <label class="wiz-label">Number of Guests</label>
                <div class="wiz-stepper-group">
                    <button type="button" class="wiz-stepper-btn" id="guests-minus" disabled>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    </button>
                    <input type="number" name="guest_count" id="guests-input"
                        class="wiz-stepper-val" min="1" max="{{ $guestCapacity }}" value="{{ min((int) old('guest_count', 2), $guestCapacity) }}" readonly>
                    <button type="button" class="wiz-stepper-btn" id="guests-plus">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Price estimate --}}
            <div class="wiz-price-bar" id="price-bar" style="display:none">
                <div class="wiz-price-bar-left">
                    <span id="pb-nights">0</span> night(s) — estimated total
                </div>
                <div class="wiz-price-bar-total" id="pb-total">₱0</div>
            </div>

        </div>
        <div class="wiz-card-footer">
            <button type="submit" class="wiz-btn-primary" id="step1-btn" disabled>
                CHOOSE YOUR ROOM
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="13 17 18 12 13 7"/><line x1="6" y1="12" x2="18" y2="12"/></svg>
            </button>
            <p class="wiz-back-link"><a href="{{ route('guest.explore') }}">← Back to room listings</a></p>
        </div>
        </form>
    </div>
</div>
@include('bookings.wizard._styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
(function(){
    const ciInput = document.getElementById('wiz-checkin');
    const coInput = document.getElementById('wiz-checkout');
    const ciDisplay = document.getElementById('ci-display');
    const coDisplay = document.getElementById('co-display');
    const ciPill = document.getElementById('ci-pill');
    const coPill = document.getElementById('co-pill');
    const guestsInput = document.getElementById('guests-input');
    const minusBtn = document.getElementById('guests-minus');
    const plusBtn = document.getElementById('guests-plus');
    const priceBar = document.getElementById('price-bar');
    const pbNights = document.getElementById('pb-nights');
    const pbTotal = document.getElementById('pb-total');
    const step1Btn = document.getElementById('step1-btn');
    const typeHint = document.getElementById('type-hint');
    const bookedDates = @json($bookedDates ?? []);
    const maxGuests = @json($guestCapacity);

    let calCI = null, calCO = null, calendar = null;

    const fmt = n => '₱' + n.toLocaleString('en-PH',{minimumFractionDigits:0});
    function fmtDate(d){ return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0'); }

    function initCalendar(){
        const el = document.getElementById('wiz-calendar');
        if(!el || calendar) return;
        calendar = new FullCalendar.Calendar(el, {
            initialView: 'dayGridMonth',
            headerToolbar: { left:'prev', center:'title', right:'next' },
            height: 'auto',
            selectable: false,
            dateClick: handleDateClick,
            events: bookedDates.map(e=>({...e, backgroundColor:'rgba(220,38,38,.12)', borderColor:'transparent', textColor:'#991b1b', classNames:['ev-booked'], display:'block'})),
            dayCellDidMount: function(info){
                if(info.dateStr < fmtDate(new Date())) info.el.classList.add('past-date');
                if(bookedDates.some(e=>info.dateStr>=e.start && info.dateStr<e.end)) info.el.classList.add('cal-booked');
            }
        });
        calendar.render();
    }

    function handleDateClick(info){
        const d = info.dateStr;
        if(d < fmtDate(new Date())) return;
        if(!calCI || (calCI && calCO)){
            calCI = d; calCO = null;
        } else if(d <= calCI){
            calCI = d; calCO = null;
        } else {
            calCO = d;
        }
        ciInput.value = calCI||'';
        coInput.value = calCO||'';
        updateDisplays();
        highlightRange();
        updatePrice();
        validate();
    }

    function highlightRange(){
        if(!calendar) return;
        calendar.getEvents().forEach(e=>{ if(e.extendedProps._userSel) e.remove(); });
        if(calCI){
            calendar.addEvent({title:'Check-in',start:calCI,allDay:true,backgroundColor:'rgba(184,154,46,.5)',borderColor:'transparent',textColor:'#B89A2E',classNames:['ev-user-sel'],display:'list-item',extendedProps:{_userSel:true}});
        }
        if(calCO){
            calendar.addEvent({title:'Check-out',start:calCO,allDay:true,backgroundColor:'rgba(184,154,46,.5)',borderColor:'transparent',textColor:'#B89A2E',classNames:['ev-user-sel'],display:'list-item',extendedProps:{_userSel:true}});
        }
        document.querySelectorAll('.fc-daygrid-day').forEach(c=>{
            c.classList.remove('cal-sel-start','cal-sel-end','cal-sel-range');
        });
        if(calCI){
            document.querySelectorAll('.fc-daygrid-day').forEach(c=>{
                const dt=c.getAttribute('data-date');
                if(!dt) return;
                if(dt===calCI) c.classList.add('cal-sel-start');
                if(calCO && dt===calCO) c.classList.add('cal-sel-end');
                if(calCI && calCO && dt>calCI && dt<calCO) c.classList.add('cal-sel-range');
            });
        }
    }

    function updateDisplays(){
        if(calCI){
            ciDisplay.textContent = new Date(calCI+'T00:00:00').toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});
            ciPill.classList.add('has-date');
        } else {
            ciDisplay.textContent='Select date'; ciPill.classList.remove('has-date');
        }
        if(calCO){
            coDisplay.textContent = new Date(calCO+'T00:00:00').toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});
            coPill.classList.add('has-date');
        } else {
            coDisplay.textContent='Select date'; coPill.classList.remove('has-date');
        }
    }

    function updatePrice(){
        if(!calCI || !calCO){ priceBar.style.display='none'; return; }
        const n = Math.round((new Date(calCO+'T00:00:00')-new Date(calCI+'T00:00:00'))/86400000);
        if(n<=0){ priceBar.style.display='none'; return; }
        pbNights.textContent = n;
        pbTotal.textContent = fmt(n * 2500);
        priceBar.style.display='flex';
    }

    function validate(){
        step1Btn.disabled = !(calCI && calCO);
    }

    document.getElementById('clear-dates').addEventListener('click',()=>{
        calCI=null; calCO=null; ciInput.value=''; coInput.value='';
        updateDisplays(); highlightRange(); updatePrice(); validate();
    });

    minusBtn.addEventListener('click',()=>{const v=parseInt(guestsInput.value)||2;if(v>1){guestsInput.value=v-1;} minusBtn.disabled=parseInt(guestsInput.value)<=1; plusBtn.disabled=parseInt(guestsInput.value)>=maxGuests;});
    plusBtn.addEventListener('click',()=>{const v=parseInt(guestsInput.value)||2;if(v<maxGuests){guestsInput.value=v+1;} minusBtn.disabled=parseInt(guestsInput.value)<=1; plusBtn.disabled=parseInt(guestsInput.value)>=maxGuests;});

    document.querySelectorAll('input[name="type"]').forEach(r=>r.addEventListener('change',()=>{
        const v=document.querySelector('input[name="type"]:checked').value;
        typeHint.textContent = v==='walk_in'
            ? 'Book on the day of your stay — requires admin approval.'
            : 'Book in advance — your reservation will be reviewed by our team.';
    }));

    if(ciInput.value) calCI=ciInput.value;
    if(coInput.value) calCO=coInput.value;
    guestsInput.value = Math.min(parseInt(guestsInput.value)||2, maxGuests);
    updateDisplays(); updatePrice(); validate();
    minusBtn.disabled = parseInt(guestsInput.value)<=1;
    plusBtn.disabled = parseInt(guestsInput.value)>=maxGuests;

    document.addEventListener('DOMContentLoaded',function(){ initCalendar(); highlightRange(); });
})();
</script>
@endsection
