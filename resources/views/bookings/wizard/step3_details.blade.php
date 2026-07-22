@extends('layouts.app')
@section('content')
@php
$steps = [
    1 => ['label' => 'Dates & Guests', 'active' => false, 'done' => true],
    2 => ['label' => 'Choose Room',     'active' => false, 'done' => true],
    3 => ['label' => 'Your Details',    'active' => true,  'done' => false],
    4 => ['label' => 'Review & Book',   'active' => false, 'done' => false],
];
@endphp
<div class="wiz-page">
    @include('bookings.wizard._stepper', compact('steps'))

    <div class="wiz-card">
        <div class="wiz-card-hero">
            <p class="wiz-hero-eyebrow">Step 3 of 4</p>
            <h1 class="wiz-hero-title">Your details</h1>
            <p class="wiz-hero-sub">Tell us who's staying and upload a valid ID for verification.</p>
        </div>

        <form method="POST" action="{{ route('booking.wizard.details.store') }}" enctype="multipart/form-data" id="wiz-step3-form">
        @csrf
        <div class="wiz-card-body">

            @if($errors->any())
                <div class="wiz-errors">
                    @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                </div>
            @endif

            {{-- Guest info --}}
            <div class="wiz-field">
                <label class="wiz-label">Guest Name <span class="wiz-required">*</span></label>
                <input type="text" name="guest_name" class="wiz-input"
                    value="{{ old('guest_name', $data['guest_name'] ?? auth()->user()->name) }}" required
                    placeholder="Full name as shown on your ID">
                @error('guest_name')<small class="wiz-err">{{ $message }}</small>@enderror
            </div>

            <div class="wiz-row">
                <div class="wiz-field">
                    <label class="wiz-label">Email <span class="wiz-required">*</span></label>
                    <input type="email" name="guest_email" class="wiz-input"
                        value="{{ old('guest_email', $data['guest_email'] ?? auth()->user()->email) }}" required
                        placeholder="you@email.com">
                    @error('guest_email')<small class="wiz-err">{{ $message }}</small>@enderror
                </div>
                <div class="wiz-field">
                    <label class="wiz-label">Phone <span class="wiz-optional">(optional)</span></label>
                    <input type="text" name="guest_phone" class="wiz-input"
                        value="{{ old('guest_phone', $data['guest_phone'] ?? '') }}"
                        placeholder="+63 9XX XXX XXXX">
                    @error('guest_phone')<small class="wiz-err">{{ $message }}</small>@enderror
                </div>
            </div>

            {{-- ID Upload --}}
            <div class="wiz-field">
                <label class="wiz-label">Valid ID Photo <span class="wiz-required">*</span></label>
                <div class="wiz-upload-zone" id="wiz-drop-zone">
                    <input type="file" name="id_image" id="wiz-id-file"
                        class="wiz-file-input" accept="image/jpeg,image/png,image/jpg,image/webp" required>
                    <div class="wiz-upload-inner" id="wiz-drop-inner">
                        <div class="wiz-upload-icon">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <p class="wiz-upload-title">Drag & drop your ID here</p>
                        <p class="wiz-upload-sub">or <span class="wiz-upload-browse">browse files</span></p>
                        <p class="wiz-upload-hint">Passport, Driver's License, National ID — JPEG, PNG, WebP — max 10 MB</p>
                    </div>
                    <div class="wiz-upload-preview" id="wiz-preview-wrap" style="display:none">
                        <img src="" id="wiz-preview-img" alt="ID Preview">
                        <button type="button" id="wiz-remove-img" class="wiz-remove-btn">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                        <div class="wiz-preview-ok">
                            <i class="fa-solid fa-circle-check"></i> ID ready to upload
                        </div>
                    </div>
                </div>
                <small class="wiz-upload-error" id="wiz-upload-error" style="display:none"></small>
                @error('id_image')<small class="wiz-err">{{ $message }}</small>@enderror
            </div>

            <div class="wiz-security-note">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Your ID is encrypted and used <strong>only</strong> for booking identity verification. It is never shared with third parties.</span>
            </div>

            {{-- Special Requests --}}
            <div class="wiz-field" style="margin-top:24px">
                <label class="wiz-label">Special Requests <span class="wiz-optional">(optional)</span></label>
                <textarea name="special_requests" class="wiz-input wiz-textarea" rows="3"
                    placeholder="e.g. Extra pillows, early check-in, airport pickup, floor preference...">{{ old('special_requests', $data['special_requests'] ?? '') }}</textarea>
            </div>

        </div>
        <div class="wiz-card-footer">
            <button type="submit" class="wiz-btn-primary" id="step3-btn">
                REVIEW YOUR BOOKING
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="13 17 18 12 13 7"/><line x1="6" y1="12" x2="18" y2="12"/></svg>
            </button>
            <p class="wiz-back-link"><a href="{{ route('booking.wizard.room') }}">← Back to room selection</a></p>
        </div>
        </form>
    </div>
</div>
@include('bookings.wizard._styles')
<script>
(function(){
    const dz=document.getElementById('wiz-drop-zone');
    const fi=document.getElementById('wiz-id-file');
    const inner=document.getElementById('wiz-drop-inner');
    const prevW=document.getElementById('wiz-preview-wrap');
    const prevI=document.getElementById('wiz-preview-img');
    const remB=document.getElementById('wiz-remove-img');
    const errEl=document.getElementById('wiz-upload-error');
    const MAX_BYTES=10*1024*1024;
    const ALLOWED=['image/jpeg','image/png','image/jpg','image/webp'];
    function showError(m){errEl.textContent=m;errEl.style.display='block';}
    function clearError(){errEl.textContent='';errEl.style.display='none';}
    function reset(){fi.value='';prevW.style.display='none';inner.style.display='block';}
    function show(f){const r=new FileReader();r.onload=e=>{prevI.src=e.target.result;prevW.style.display='block';inner.style.display='none';};r.readAsDataURL(f);}
    function process(f){clearError();if(!ALLOWED.includes(f.type)){showError('Only JPEG, PNG, or WebP allowed.');reset();return;}if(f.size>MAX_BYTES){showError('File too large. Use an image under 10 MB.');reset();return;}show(f);}
    fi.addEventListener('change',()=>{if(fi.files[0])process(fi.files[0]);});
    remB.addEventListener('click',e=>{e.stopPropagation();reset();clearError();});
    ['dragover','dragenter'].forEach(ev=>dz.addEventListener(ev,e=>{e.preventDefault();dz.classList.add('dragover');}));
    ['dragleave','drop'].forEach(ev=>dz.addEventListener(ev,e=>{e.preventDefault();dz.classList.remove('dragover');}));
    dz.addEventListener('drop',e=>{const f=e.dataTransfer.files[0];if(f){const dt=new DataTransfer();dt.items.add(f);fi.files=dt.files;process(f);}});
})();
</script>
@endsection
