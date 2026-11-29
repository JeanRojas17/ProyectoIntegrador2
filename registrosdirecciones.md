# Registro de direcciones - respaldo de cambio

Este documento guarda la implementación anterior de direcciones por si se quiere revertir el cambio al constructor estructurado de nomenclatura colombiana.

## Alcance del cambio

- `resources/views/envios/_form.blade.php`: campos `direccion_origen` y `direccion_destino` pasaron de input texto abierto a componente `x-direccion-colombia`.
- `resources/views/clientes/_form.blade.php`: campo `direccion` pasó de input texto abierto a componente `x-direccion-colombia`.
- `resources/views/components/direccion-colombia.blade.php`: nuevo componente reutilizable.
- `public/js/direccion-colombia.js`: lógica de armado, vista previa, validación y parseo.
- `resources/views/layouts/app.blade.php`: se agregó `@stack('scripts')` para cargar scripts por vista.

## Cómo deshacer

1. Eliminar `resources/views/components/direccion-colombia.blade.php`.
2. Eliminar `public/js/direccion-colombia.js`.
3. Quitar `@stack('scripts')` de `resources/views/layouts/app.blade.php` si no se usa para otra cosa.
4. Restaurar los bloques originales indicados abajo.

## Envíos - bloque original

Archivo: `resources/views/envios/_form.blade.php`

```blade
        <div class="col-md-6">
            <label class="form-label">Dirección de recojo (origen)</label>
            <input type="text" name="direccion_origen" class="form-control @error('direccion_origen') is-invalid @enderror"
                   value="{{ old('direccion_origen', $envio->direccion_origen ?? '') }}"
                   placeholder="Ej: Cra 54 #43-23, La Floresta, Cali" required>
            @error('direccion_origen')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Dirección de entrega (destino)</label>
            <input type="text" name="direccion_destino" class="form-control @error('direccion_destino') is-invalid @enderror"
                   value="{{ old('direccion_destino', $envio->direccion_destino ?? '') }}"
                   placeholder="Ej: Calle 5 #12-34, El Granada, Cali" required>
            @error('direccion_destino')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
```

## Clientes - bloque original

Archivo: `resources/views/clientes/_form.blade.php`

```blade
        <div class="col-md-4">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control @error('direccion') is-invalid @enderror"
                   value="{{ old('direccion', $cliente->direccion ?? '') }}">
            @error('direccion')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
```

## Datos

No se cambió la base de datos ni el formato guardado. Los campos siguen almacenando la dirección completa en un solo string (`envios.direccion_origen`, `envios.direccion_destino`, `clientes.direccion`). Por eso la reversión solo requiere restaurar las vistas/JS.
