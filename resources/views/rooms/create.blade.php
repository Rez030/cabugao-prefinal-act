@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <p class="eyebrow">Operations</p>
        <h1>Create Room</h1>
    </div>
</div>

@include('rooms._form', ['mode' => 'create'])
@endsection
