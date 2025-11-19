@extends('layouts.app')

@section('content')
<h1>Editar Persona</h1>

<form action="{{ route('personas.update', $persona) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombres</label>
        <input type="text" class="form-control" id="nombres" name="nombres" value="{{ old('nombres', $persona->nombres) }}" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $persona->email) }}" required>
</div>
    <div class="mb-3">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $persona->telefono) }}">
    </div>
    <div class="mb-3">
        <label for="direccion" class="form-label">Dirección</label>
        <textarea class="form-control" id="direccion" name="direccion">{{ old('direccion', $persona->direccion) }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('personas.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection