@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <p class="eyebrow">Operations</p>
        <h1>Edit Room</h1>
    </div>
</div>

@include('rooms._form', ['mode' => 'edit', 'room' => $room])
@endsection
