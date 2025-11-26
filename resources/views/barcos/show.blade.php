@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center mt-5">
    <div class="card shadow" style="max-width: 600px; width: 100%;">
        <div class="card-header text-center">
            <h3>Detalles del Barco</h3>
        </div>

        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $barco->nombre }}</p>
            <p><strong>Capacidad:</strong> {{ $barco->capacidad }}</p>
            <p><strong>Capitán:</strong> {{ $barco->capitan }}</p>
            <p><strong>Categoría:</strong> {{ $barco->categoria->nombre ?? 'Sin categoría' }}</p>

            <div class="text-center mt-3">
                <a href="{{ route('barcos.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </div>
    </div>
</div>
@endsection
