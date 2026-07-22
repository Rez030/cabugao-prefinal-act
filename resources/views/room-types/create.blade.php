@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <p class="eyebrow">Inventory</p>
        <h1>Create Room Type</h1>
    </div>
</div>

@include('room-types._form', ['mode' => 'create'])
@endsection
