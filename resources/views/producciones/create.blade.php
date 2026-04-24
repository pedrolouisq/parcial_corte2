@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="glass-card">
        <h2>Nueva Producción Musical</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Registra los detalles del nuevo proyecto musical.</p>

        <form action="{{ route('producciones.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="titulo">Título de la Obra</label>
                <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}" placeholder="Ej: Bohemian Rhapsody" required>
                @error('titulo') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="artista">Artista / Banda</label>
                <input type="text" name="artista" id="artista" value="{{ old('artista') }}" placeholder="Ej: Queen" required>
                @error('artista') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="genero">Género</label>
                    <input type="text" name="genero" id="genero" value="{{ old('genero') }}" placeholder="Ej: Rock Progresivo" required>
                    @error('genero') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label for="fecha_lanzamiento">Fecha de Lanzamiento</label>
                    <input type="date" name="fecha_lanzamiento" id="fecha_lanzamiento" value="{{ old('fecha_lanzamiento') }}" required>
                    @error('fecha_lanzamiento') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="estudio">Estudio de Grabación</label>
                    <input type="text" name="estudio" id="estudio" value="{{ old('estudio') }}" placeholder="Ej: Abbey Road" required>
                    @error('estudio') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label for="costo">Inversión / Costo ($)</label>
                    <input type="number" step="0.01" name="costo" id="costo" value="{{ old('costo') }}" placeholder="0.00" required>
                    @error('costo') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 2;">Registrar Producción</button>
                <a href="{{ route('producciones.index') }}" class="btn btn-secondary" style="flex: 1; justify-content: center;">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection
