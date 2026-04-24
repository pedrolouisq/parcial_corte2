@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="glass-card">
        <h2>Editar Producción</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Actualiza los detalles de <strong>{{ $produccion->titulo }}</strong>.</p>

        <form action="{{ route('producciones.update', $produccion) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $produccion->titulo) }}" required>
                @error('titulo') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="artista">Artista</label>
                <input type="text" name="artista" id="artista" value="{{ old('artista', $produccion->artista) }}" required>
                @error('artista') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="genero">Género</label>
                    <input type="text" name="genero" id="genero" value="{{ old('genero', $produccion->genero) }}" required>
                    @error('genero') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label for="fecha_lanzamiento">Fecha</label>
                    <input type="date" name="fecha_lanzamiento" id="fecha_lanzamiento" value="{{ old('fecha_lanzamiento', $produccion->fecha_lanzamiento) }}" required>
                    @error('fecha_lanzamiento') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="estudio">Estudio</label>
                    <input type="text" name="estudio" id="estudio" value="{{ old('estudio', $produccion->estudio) }}" required>
                    @error('estudio') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label for="costo">Costo ($)</label>
                    <input type="number" step="0.01" name="costo" id="costo" value="{{ old('costo', $produccion->costo) }}" required>
                    @error('costo') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 2;">Actualizar Producción</button>
                <a href="{{ route('producciones.index') }}" class="btn btn-secondary" style="flex: 1; justify-content: center;">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
