@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nuevo Barco</h1>
    <form action="{{ route('barcos.store') }}" method="POST">
        @include('barcos._form')
    </form>
</div>
@endsection
