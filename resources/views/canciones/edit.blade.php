@extends('layouts.app')

@section('title', 'Editar Canción')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg p-4">
            <h2 class="fw-bold mb-4">Editar Canción</h2>
            
            <form action="{{ route('canciones.update', $cancione) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título de la Canción</label>
                    <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo', $cancione->titulo) }}" required>
                    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="artista" class="form-label">Artista / Banda</label>
                        <input type="text" name="artista" id="artista" class="form-control @error('artista') is-invalid @enderror" value="{{ old('artista', $cancione->artista) }}" required>
                        @error('artista') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="genero" class="form-label">Género</label>
                        <select name="genero" id="genero" class="form-select @error('genero') is-invalid @enderror" required>
                            <option value="Rock" {{ old('genero', $cancione->genero) == 'Rock' ? 'selected' : '' }}>Rock</option>
                            <option value="Pop" {{ old('genero', $cancione->genero) == 'Pop' ? 'selected' : '' }}>Pop</option>
                            <option value="Reggaeton" {{ old('genero', $cancione->genero) == 'Reggaeton' ? 'selected' : '' }}>Reggaeton</option>
                            <option value="Jazz" {{ old('genero', $cancione->genero) == 'Jazz' ? 'selected' : '' }}>Jazz</option>
                            <option value="Electrónica" {{ old('genero', $cancione->genero) == 'Electrónica' ? 'selected' : '' }}>Electrónica</option>
                        </select>
                        @error('genero') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="duracion" class="form-label">Duración (MM:SS)</label>
                        <input type="text" name="duracion" id="duracion" class="form-control @error('duracion') is-invalid @enderror" value="{{ old('duracion', $cancione->duracion) }}" required>
                        @error('duracion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="fecha_lanzamiento" class="form-label">Fecha Lanzamiento</label>
                        <input type="date" name="fecha_lanzamiento" id="fecha_lanzamiento" class="form-control @error('fecha_lanzamiento') is-invalid @enderror" value="{{ old('fecha_lanzamiento', $cancione->fecha_lanzamiento) }}" required>
                        @error('fecha_lanzamiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4 pt-2">
                    <button type="submit" class="btn btn-warning px-5 fw-bold">Actualizar Canción</button>
                    <a href="{{ route('canciones.index') }}" class="btn btn-outline-secondary px-4 ms-2 text-white">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
