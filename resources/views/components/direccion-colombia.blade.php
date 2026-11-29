@props([
    'name',
    'label' => 'Dirección',
    'value' => '',
    'required' => false,
    'idPrefix' => null,
    'hint' => null,
    'accent' => '#0d6efd',
])

@php
    $id = $idPrefix ?: preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
    $oldValue = old($name, $value);
    $hasError = $errors->has($name);
    $letras = array_merge([''], range('A', 'Z'));
    $tiposVia = ['Calle','Carrera','Avenida','Avenida Calle','Avenida Carrera','Diagonal','Transversal','Circular','Autopista','Variante','Kilómetro'];
    $cuadrantes = ['', 'Norte', 'Sur', 'Este', 'Oeste'];
@endphp

<div class="direccion-colombia border rounded-3 bg-light p-3 p-md-4" style="border-left: 4px solid {{ $accent }} !important;" data-dc-required="{{ $required ? '1' : '0' }}" data-dc-value="{{ e($oldValue) }}" data-dc-name="{{ $name }}">
    <div class="fw-semibold mb-3" style="color: {{ $accent }};">{{ $label }} @if($required)<span class="text-danger">*</span>@endif</div>

    <div class="row g-3">
        <div class="col-6 col-md-4 col-xl-4">
            <label class="form-label small mb-1" for="{{ $id }}_tipo">Tipo vía @if($required)<span class="text-danger">*</span>@endif</label>
            <select class="form-select @if($hasError) is-invalid @endif" id="{{ $id }}_tipo" data-dc="tipo">
                <option value="">Seleccione...</option>
                @foreach($tiposVia as $tipo)
                    <option value="{{ $tipo }}">{{ $tipo }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2 col-xl-2">
            <label class="form-label small mb-1" for="{{ $id }}_via">N° vía @if($required)<span class="text-danger">*</span>@endif</label>
            <input type="text" inputmode="numeric" class="form-control @if($hasError) is-invalid @endif" id="{{ $id }}_via" data-dc="via" placeholder="26" maxlength="4">
        </div>
        <div class="col-6 col-md-2 col-xl-2">
            <label class="form-label small mb-1" for="{{ $id }}_letra">Letra vía</label>
            <select class="form-select" id="{{ $id }}_letra" data-dc="letra">
                @foreach($letras as $l)
                    <option value="{{ $l }}">{{ $l === '' ? '—' : $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2 col-xl-2">
            <label class="form-label small mb-1" for="{{ $id }}_bis">Bis</label>
            <select class="form-select" id="{{ $id }}_bis" data-dc="bis">
                <option value="">—</option>
                <option value="Bis">Bis</option>
            </select>
        </div>
        <div class="col-6 col-md-2 col-xl-2">
            <label class="form-label small mb-1" for="{{ $id }}_cuadrante">Cuadrante</label>
            <select class="form-select" id="{{ $id }}_cuadrante" data-dc="cuadrante">
                @foreach($cuadrantes as $c)
                    <option value="{{ $c }}">{{ $c === '' ? '—' : $c }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2 col-xl-2">
            <label class="form-label small mb-1" for="{{ $id }}_placa">N° placa @if($required)<span class="text-danger">*</span>@endif</label>
            <input type="text" inputmode="numeric" class="form-control @if($hasError) is-invalid @endif" id="{{ $id }}_placa" data-dc="placa" placeholder="49" maxlength="4">
        </div>
        <div class="col-6 col-md-2 col-xl-2">
            <label class="form-label small mb-1" for="{{ $id }}_letraPlaca">Letra placa</label>
            <select class="form-select" id="{{ $id }}_letraPlaca" data-dc="letraPlaca">
                @foreach($letras as $l)
                    <option value="{{ $l }}">{{ $l === '' ? '—' : $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2 col-xl-2">
            <label class="form-label small mb-1" for="{{ $id }}_final">N° final @if($required)<span class="text-danger">*</span>@endif</label>
            <input type="text" inputmode="numeric" class="form-control @if($hasError) is-invalid @endif" id="{{ $id }}_final" data-dc="final" placeholder="09" maxlength="3">
        </div>
        <div class="col-6 col-md-3 col-xl-3">
            <label class="form-label small mb-1" for="{{ $id }}_complemento">Complemento</label>
            <input type="text" class="form-control" id="{{ $id }}_complemento" data-dc="complemento" placeholder="Apto, Casa, Bodega">
        </div>
        <div class="col-6 col-md-3 col-xl-3">
            <label class="form-label small mb-1" for="{{ $id }}_barrio">Barrio / sector</label>
            <input type="text" class="form-control" id="{{ $id }}_barrio" data-dc="barrio" placeholder="Versalles">
        </div>
    </div>

    <input type="hidden" name="{{ $name }}" class="dc-final" value="{{ e($oldValue) }}">
    <div class="mt-3 p-2 px-3 bg-white border rounded">
        <span class="small text-muted">Vista previa:</span>
        <span class="dc-preview fw-bold text-dark ms-1">—</span>
    </div>
    <div class="dc-error text-danger small mt-2" style="display:none;"></div>
    @error($name)
        <div class="text-danger small mt-2">{{ $message }}</div>
    @enderror
    @if($hint)
        <div class="form-text mt-2">{{ $hint }}</div>
    @endif
</div>

@once
    @push('scripts')
        <script src="{{ asset('js/direccion-colombia.js') }}"></script>
    @endpush
@endonce
