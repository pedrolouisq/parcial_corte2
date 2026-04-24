@extends('layouts.app')

@section('content')
<div class="glass-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Gestión de Producciones Musicales</h2>
        <span class="badge badge-info">{{ $producciones->count() }} Proyectos</span>
    </div>

    @if($producciones->isEmpty())
        <div style="text-align: center; padding: 4rem 2rem;">
            <p style="color: var(--text-muted); font-size: 1.25rem;">No hay producciones registradas actualmente.</p>
            <a href="{{ route('producciones.create') }}" class="btn btn-primary" style="margin-top: 1.5rem;">Crea tu primer proyecto</a>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Artista</th>
                        <th>Género</th>
                        <th>Lanzamiento</th>
                        <th>Estudio</th>
                        <th>Costo</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($producciones as $produccion)
                        <tr>
                            <td style="font-weight: 600;">{{ $produccion->titulo }}</td>
                            <td>{{ $produccion->artista }}</td>
                            <td><span class="badge badge-info">{{ $produccion->genero }}</span></td>
                            <td>{{ $produccion->fecha_lanzamiento }}</td>
                            <td>{{ $produccion->estudio }}</td>
                            <td>${{ number_format($produccion->costo, 2) }}</td>
                            <td style="text-align: right; display: flex; justify-content: flex-end; gap: 0.5rem;">
                                <a href="{{ route('producciones.edit', $produccion) }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Editar</a>
                                <form action="{{ route('producciones.destroy', $produccion) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta producción?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Borrar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
