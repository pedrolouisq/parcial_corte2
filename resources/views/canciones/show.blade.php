@extends('layouts.app')

@section('title', 'Detalle de Canción')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg p-5">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h1 class="fw-bold mb-0 text-white">{{ $cancione->titulo }}</h1>
                    <p class="text-primary fs-4 fw-semibold">{{ $cancione->artista }}</p>
                </div>
                <span class="badge bg-secondary fs-6">{{ $cancione->genero }}</span>
            </div>

            <div class="bg-dark p-4 rounded-3 mb-5 border border-secondary border-opacity-25">
                <div class="row g-4">
                    <div class="col-6">
                        <label class="text-secondary small text-uppercase fw-bold mb-1 d-block">Duración</label>
                        <span class="fs-5 fw-bold text-white">{{ $cancione->duracion }}</span>
                    </div>
                    <div class="col-6">
                        <label class="text-secondary small text-uppercase fw-bold mb-1 d-block">Lanzamiento</label>
                        <span class="fs-5 fw-bold text-white">{{ \Carbon\Carbon::parse($cancione->fecha_lanzamiento)->toFormattedDateString() }}</span>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 mt-auto">
                <a href="{{ route('canciones.edit', $cancione) }}" class="btn btn-warning px-5 fw-bold">Editar Detalles</a>
                <a href="{{ route('canciones.index') }}" class="btn btn-outline-secondary px-4 text-white">Volver</a>
            </div>
        </div>
    </div>
</div>
@endsection
