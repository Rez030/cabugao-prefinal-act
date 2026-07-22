@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <p class="eyebrow">Reservations</p>
        <h1>Edit Booking</h1>
    </div>
</div>

@include('bookings._form', ['mode' => 'edit', 'booking' => $booking])
@endsection
