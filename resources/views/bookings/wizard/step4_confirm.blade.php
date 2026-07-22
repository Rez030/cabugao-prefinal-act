@extends('layouts.app')
@section('content')
@php
$steps = [
    1 => ['label' => 'Dates & Guests', 'active' => false, 'done' => true],
    2 => ['label' => 'Choose Room',     'active' => false, 'done' => true],
    3 => ['label' => 'Your Details',    'active' => false, 'done' => true],
    4 => ['label' => 'Review & Book',   'active' => true,  'done' => false],
];
$checkIn  = \Carbon\Carbon::parse($data['check_in_date']);
$checkOut = \Carbon\Carbon::parse($data['check_out_date']);
$nights   = max(1, $checkIn->diffInDays($checkOut));
$isWalkIn = ($data['type'] ?? 'reserve') === 'walk_in';
@endphp
<div class="wiz-page">
    @include('bookings.wizard._stepper', compact('steps'))

    <div class="wiz-card">
        <div class="wiz-card-hero">
            <p class="wiz-hero-eyebrow">Step 4 of 4</p>
            <h1 class="wiz-hero-title">Review & book</h1>
            <p class="wiz-hero-sub">Double-check your details and choose how to pay.</p>
        </div>

        <form method="POST" action="{{ route('booking.wizard.confirm.store') }}" id="wiz-step4-form">
        @csrf
        <div class="wiz-card-body">

            @if($errors->any())
                <div class="wiz-errors">
                    @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                </div>
            @endif

            @if($isWalkIn)
            <div class="wiz-walkin-notice">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    <strong>Walk-in Booking</strong>
                    <p>This booking will be sent for admin approval. You'll be notified once it's confirmed.</p>
                </div>
            </div>
            @endif

            {{-- ── Booking Summary ── --}}
            <div class="wiz-review-section">
                <div class="wiz-review-header">
                    <div class="wiz-review-icon">
                        <i class="fa-solid fa-bed"></i>
                    </div>
                    <div>
                        <p class="wiz-review-title">Booking Summary</p>
                        <p class="wiz-review-sub">{{ $isWalkIn ? 'Walk-in' : 'Reservation' }} — {{ $data['reservation_code'] ?? 'Pending' }}</p>
                    </div>
                </div>
                <div class="wiz-review-grid">
                    <div class="wiz-review-cell">
                        <div class="lbl">Guest Name</div>
                        <div class="val">{{ $data['guest_name'] }}</div>
                    </div>
                    <div class="wiz-review-cell">
                        <div class="lbl">Room</div>
                        <div class="val">{{ $room->roomType->name ?? '—' }} · {{ $room->room_number }}</div>
                    </div>
                    <div class="wiz-review-cell">
                        <div class="lbl">Check-in</div>
                        <div class="val mono">{{ $checkIn->format('D, M d Y') }}</div>
                    </div>
                    <div class="wiz-review-cell">
                        <div class="lbl">Check-out</div>
                        <div class="val mono">{{ $checkOut->format('D, M d Y') }}</div>
                    </div>
                    <div class="wiz-review-cell">
                        <div class="lbl">Duration</div>
                        <div class="val mono">{{ $nights }} {{ $nights == 1 ? 'night' : 'nights' }}</div>
                    </div>
                    <div class="wiz-review-cell">
                        <div class="lbl">Guests</div>
                        <div class="val">{{ $data['guest_count'] }} {{ $data['guest_count'] == 1 ? 'guest' : 'guests' }}</div>
                    </div>
                </div>
            </div>

            {{-- ── Guest Details ── --}}
            <div class="wiz-review-section">
                <div class="wiz-review-header">
                    <div class="wiz-review-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <p class="wiz-review-title">Guest Information</p>
                        <p class="wiz-review-sub">{{ $data['guest_email'] ?? '—' }}{{ $data['guest_phone'] ? ' · ' . $data['guest_phone'] : '' }}</p>
                    </div>
                </div>
                @if(!empty($data['special_requests']))
                <div style="padding:12px 16px;background:var(--bg-primary);border:1px solid var(--border);border-radius:8px;font-size:.85rem;color:var(--text-secondary);line-height:1.5">
                    <span style="font-size:.68rem;text-transform:uppercase;letter-spacing:.12em;color:var(--text-faint);font-weight:700;display:block;margin-bottom:4px">Special Requests</span>
                    {{ $data['special_requests'] }}
                </div>
                @endif
                <div style="margin-top:12px;display:flex;align-items:center;gap:8px;font-size:.82rem;color:#16a34a">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>ID uploaded and ready for verification</span>
                </div>
            </div>

            {{-- ── Payment ── --}}
            <div class="wiz-review-section" id="payment-section">
                <div class="wiz-review-header">
                    <div class="wiz-review-icon">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <div>
                        <p class="wiz-review-title">Payment Method <span class="wiz-required">*</span></p>
                        <p class="wiz-review-sub">Choose how you'd like to pay</p>
                    </div>
                </div>

                @error('payment_method')<small class="wiz-err" style="margin-bottom:12px;display:block">{{ $message }}</small>@enderror
                <small class="wiz-err" id="wiz-method-error" style="margin-bottom:12px;display:none">
                    <i class="fa-solid fa-circle-exclamation"></i> Please select a payment method.
                </small>

                <div class="wiz-pay-grid" id="wiz-pay-methods">
                    <label class="wiz-pay-opt">
                        <input type="radio" name="payment_method" value="cash" {{ old('payment_method') === 'cash' ? 'checked' : '' }}>
                        <div class="wiz-pay-card">
                            <div class="wiz-pay-card-icon" style="background:rgba(5,150,105,.08);color:#059669">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>
                            <div>
                                <div class="wiz-pay-card-name">Cash</div>
                                <div class="wiz-pay-card-desc">Pay at check-in</div>
                            </div>
                        </div>
                    </label>
                    <label class="wiz-pay-opt">
                        <input type="radio" name="payment_method" value="credit_card" {{ old('payment_method') === 'credit_card' ? 'checked' : '' }}>
                        <div class="wiz-pay-card">
                            <div class="wiz-pay-card-icon" style="background:rgba(37,99,235,.08);color:#2563EB">
                                <i class="fa-solid fa-credit-card"></i>
                            </div>
                            <div>
                                <div class="wiz-pay-card-name">Credit Card</div>
                                <div class="wiz-pay-card-desc">Visa, Mastercard</div>
                            </div>
                        </div>
                    </label>
                    <label class="wiz-pay-opt">
                        <input type="radio" name="payment_method" value="debit_card" {{ old('payment_method') === 'debit_card' ? 'checked' : '' }}>
                        <div class="wiz-pay-card">
                            <div class="wiz-pay-card-icon" style="background:rgba(139,92,246,.08);color:#8B5CF6">
                                <i class="fa-solid fa-clone"></i>
                            </div>
                            <div>
                                <div class="wiz-pay-card-name">Debit Card</div>
                                <div class="wiz-pay-card-desc">Direct deduction</div>
                            </div>
                        </div>
                    </label>
                    <label class="wiz-pay-opt">
                        <input type="radio" name="payment_method" value="gcash" {{ old('payment_method') === 'gcash' ? 'checked' : '' }}>
                        <div class="wiz-pay-card">
                            <div class="wiz-pay-card-icon" style="background:rgba(0,112,255,.08);color:#0070FF">
                                <i class="fa-solid fa-mobile-screen-button"></i>
                            </div>
                            <div>
                                <div class="wiz-pay-card-name">GCash</div>
                                <div class="wiz-pay-card-desc">E-wallet</div>
                            </div>
                        </div>
                    </label>
                    <label class="wiz-pay-opt">
                        <input type="radio" name="payment_method" value="maya" {{ old('payment_method') === 'maya' ? 'checked' : '' }}>
                        <div class="wiz-pay-card">
                            <div class="wiz-pay-card-icon" style="background:rgba(5,150,105,.08);color:#00C853">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                            <div>
                                <div class="wiz-pay-card-name">Maya</div>
                                <div class="wiz-pay-card-desc">E-wallet</div>
                            </div>
                        </div>
                    </label>
                    <label class="wiz-pay-opt">
                        <input type="radio" name="payment_method" value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'checked' : '' }}>
                        <div class="wiz-pay-card">
                            <div class="wiz-pay-card-icon" style="background:rgba(184,154,46,.08);color:#B89A2E">
                                <i class="fa-solid fa-building-columns"></i>
                            </div>
                            <div>
                                <div class="wiz-pay-card-name">Bank Transfer</div>
                                <div class="wiz-pay-card-desc">Online or in-branch</div>
                            </div>
                        </div>
                    </label>
                </div>

                <div class="wiz-pay-details" id="pay-details" style="display:none">
                    <div class="wiz-field" id="field-txn" style="display:none">
                        <label class="wiz-label">Reference ID <span class="wiz-required">*</span></label>
                        <input type="text" name="transaction_id" id="wiz-txn" class="wiz-input wiz-mono"
                            value="{{ old('transaction_id') }}" placeholder="e.g. GC-20260721-ABCD">
                        <small class="wiz-hint" id="wiz-txn-hint">Enter the reference number from your payment confirmation.</small>
                        <small class="wiz-err" id="wiz-txn-error" style="display:none">You must enter a reference ID before continuing.</small>
                    </div>
                    <div class="wiz-field" id="field-notes" style="display:none">
                        <label class="wiz-label">Payment Notes <span class="wiz-optional">(optional)</span></label>
                        <textarea name="payment_notes" class="wiz-input wiz-textarea" rows="2"
                            placeholder="Any notes about your payment...">{{ old('payment_notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ── Total ── --}}
            <div class="wiz-total-bar">
                <span class="lbl">Total Amount</span>
                <span class="amt">₱{{ number_format($data['total_price'], 2) }}</span>
            </div>

        </div>
        <div class="wiz-card-footer">
            <button type="submit" class="wiz-btn-primary" id="step4-btn">
                <i class="fa-solid fa-lock"></i>
                CONFIRM BOOKING
            </button>
            <p class="wiz-back-link"><a href="{{ route('booking.wizard.details') }}">← Back to details</a></p>
        </div>
        </form>
    </div>
</div>
@include('bookings.wizard._styles')
<script>
(function(){
    const methods = document.querySelectorAll('input[name="payment_method"]');
    const payDetails = document.getElementById('pay-details');
    const fieldTxn = document.getElementById('field-txn');
    const fieldNotes = document.getElementById('field-notes');
    const txnInput = document.getElementById('wiz-txn');
    const txnError = document.getElementById('wiz-txn-error');
    const txnHint = document.getElementById('wiz-txn-hint');
    const methodError = document.getElementById('wiz-method-error');
    const payMethods = document.getElementById('wiz-pay-methods');
    const form = document.getElementById('wiz-step4-form');

    const digital = ['credit_card','debit_card','gcash','maya','bank_transfer'];

    function update(){
        const sel = document.querySelector('input[name="payment_method"]:checked');
        if(!sel){ payDetails.style.display='none'; return; }
        methodError.style.display='none';
        payMethods.style.borderColor='';
        if(digital.includes(sel.value)){
            payDetails.style.display='block';
            fieldTxn.style.display='block';
            fieldNotes.style.display='block';
            txnInput.setAttribute('required','required');
            validateTxn();
        } else {
            payDetails.style.display='none';
            txnInput.removeAttribute('required');
            txnError.style.display='none';
            txnHint.style.display='block';
        }
    }

    function validateTxn(){
        if(txnInput.value.trim().length===0){
            txnError.style.display='block'; txnHint.style.display='none';
            txnInput.style.borderColor='#DC2626'; return false;
        }
        txnError.style.display='none'; txnHint.style.display='block';
        txnInput.style.borderColor=''; return true;
    }

    txnInput.addEventListener('input', validateTxn);

    form.addEventListener('submit', function(e){
        const sel = document.querySelector('input[name="payment_method"]:checked');
        let valid = true;
        if(!sel){
            methodError.style.display='block';
            payMethods.style.borderColor='#DC2626';
            payMethods.scrollIntoView({behavior:'smooth',block:'center'});
            valid = false;
        } else {
            methodError.style.display='none';
            payMethods.style.borderColor='';
        }
        if(sel && digital.includes(sel.value)){
            if(!validateTxn()) valid = false;
        }
        if(!valid) e.preventDefault();
    });

    methods.forEach(m=>m.addEventListener('change',update));
    update();
})();
</script>
@endsection
