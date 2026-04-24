@extends('layouts.app')

@section('title', 'Biblioteca de Canciones')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h1 class="fw-bold">Biblioteca de Canciones</h1>
        <p class="text-secondary">Gestión de producciones musicales de NeusRecords.</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('canciones.create') }}" class="btn btn-primary px-4 fw-bold">Registrar Canción</a>
    </div>
</div>

<div class="card shadow-sm border-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-dark text-white">
                <tr>
                    <th class="ps-4">Título</th>
                    <th>Artista</th>
                    <th>Género</th>
                    <th>Duración</th>
                    <th>Lanzamiento</th>
                    <th class="text-end pe-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($canciones as $cancion)
                <tr>
                    <td class="ps-4 fw-bold">{{ $cancion->titulo }}</td>
                    <td>{{ $cancion->artista }}</td>
                    <td><span class="badge bg-secondary">{{ $cancion->genero }}</span></td>
                    <td>{{ $cancion->duracion }}</td>
                    <td>{{ \Carbon\Carbon::parse($cancion->fecha_lanzamiento)->format('d/m/Y') }}</td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('canciones.show', $cancion) }}" class="btn btn-sm btn-outline-info">Ver</a>
                            <a href="{{ route('canciones.edit', $cancion) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                            <form action="{{ route('canciones.destroy', $cancion) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar esta canción?')">Borrar</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <p class="text-secondary mb-0">No hay canciones registradas.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
