@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Barco</h1>
    <form action="{{ route('barcos.update', $barco) }}" method="POST">
        @method('PUT')
        @include('barcos._form')
    </form>
</div>
@endsection
