@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <p class="eyebrow">Guests</p>
        <h1>Create Guest</h1>
    </div>
</div>

@include('guests._form', ['mode' => 'create'])
@endsection
