@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Personas</h1>
    <a href="{{ route('personas.create') }}" class="btn btn-primary">Nueva Persona</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>nombres</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
@forelse($personas as $persona)
            <tr>
                <td>{{ $persona->id }}</td>
                <td>{{ $persona->nombres }}</td>
                <td>{{ $persona->email }}</td>
                <td>{{ $persona->telefono ?? '—' }}</td>
                <td>

<a href="{{ route('personas.edit', $persona) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('personas.destroy', $persona) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No hay personas registradas.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection