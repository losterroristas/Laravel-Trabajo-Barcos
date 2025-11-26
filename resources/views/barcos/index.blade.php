@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">Barcos</h1>

    <div class="mb-3 d-flex justify-content-between">
        <form class="form-inline" method="GET" action="{{ route('barcos.index') }}">
            <div class="input-group">
                <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control" placeholder="Buscar por nombre o capitán">

                <select name="categoria_id" class="form-select ms-2">
                    <option value="">Todas las categorías</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nombre }}
                        </option>
                    @endforeach
                </select>

                <button class="btn btn-primary ms-2">Buscar</button>
            </div>
        </form>

        <a href="{{ route('barcos.create') }}" class="btn btn-success">Nuevo Barco</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-bordered align-middle">
        <thead class="text-center">
            <tr>
                <th>
                    <a href="{{ route('barcos.index', array_merge(request()->query(), ['sort'=>'nombre','dir'=> request('dir')=='asc' && request('sort')=='nombre' ? 'desc' : 'asc'])) }}">
                        Nombre
                        @if(request('sort')=='nombre') {!! request('dir')=='asc' ? '&#9650;' : '&#9660;' !!} @endif
                    </a>
                </th>

                <th>
                    <a href="{{ route('barcos.index', array_merge(request()->query(), ['sort'=>'capacidad','dir'=> request('dir')=='asc' && request('sort')=='capacidad' ? 'desc' : 'asc'])) }}">
                        Capacidad
                        @if(request('sort')=='capacidad') {!! request('dir')=='asc' ? '&#9650;' : '&#9660;' !!} @endif
                    </a>
                </th>

                <th>
                    <a href="{{ route('barcos.index', array_merge(request()->query(), ['sort'=>'capitan','dir'=> request('dir')=='asc' && request('sort')=='capitan' ? 'desc' : 'asc'])) }}">
                        Capitán
                        @if(request('sort')=='capitan') {!! request('dir')=='asc' ? '&#9650;' : '&#9660;' !!} @endif
                    </a>
                </th>

                <th>
                    <a href="{{ route('barcos.index', array_merge(request()->query(), ['sort'=>'categoria_id','dir'=> request('dir')=='asc' && request('sort')=='categoria_id' ? 'desc' : 'asc'])) }}">
                        Categoría
                        @if(request('sort')=='categoria_id') {!! request('dir')=='asc' ? '&#9650;' : '&#9660;' !!} @endif
                    </a>
                </th>

                <th class="text-center">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($barcos as $barco)
                <tr>
                    <td>{{ $barco->nombre }}</td>
                    <td>{{ $barco->capacidad }}</td>
                    <td>{{ $barco->capitan }}</td>
                    <td>{{ $barco->categoria->nombre ?? '—' }}</td>

                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('barcos.show', $barco) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('barcos.edit', $barco) }}" class="btn btn-sm btn-primary">Editar</a>

                            <form action="{{ route('barcos.destroy', $barco) }}" method="POST" onsubmit="return confirm('¿Eliminar barco?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Borrar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No hay barcos</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $barcos->links() }}
</div>
@endsection
