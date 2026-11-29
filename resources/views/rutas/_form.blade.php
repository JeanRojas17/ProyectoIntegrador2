@php($ruta = $ruta ?? null)

<form method="POST" action="{{ $ruta ? route('rutas.update', $ruta) : route('rutas.store') }}">
    @csrf
    @if ($ruta)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Origen</label>
            <input type="text" name="origen" class="form-control text-uppercase @error('origen') is-invalid @enderror"
                   value="{{ old('origen', $ruta->origen ?? '') }}" required>
            @error('origen')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Destino</label>
            <input type="text" name="destino" class="form-control text-uppercase @error('destino') is-invalid @enderror"
                   value="{{ old('destino', $ruta->destino ?? '') }}" required>
            @error('destino')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <small class="text-muted">La distancia y el tiempo se calculan automáticamente al guardar.</small>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ $ruta ? 'Actualizar' : 'Guardar' }}</button>
        <a href="{{ route('rutas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
