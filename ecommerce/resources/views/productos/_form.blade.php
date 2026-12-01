
<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input id="nombre" name="nombre"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $producto->nombre ?? '') }}" required>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción</label>
    <textarea id="descripcion" name="descripcion"
              class="form-control @error('descripcion') is-invalid @enderror"
              required>{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="imagen" class="form-label">Imagen principal</label>
    <input id="imagen" name="imagen" type="file"
           accept="image/jpeg,image/png,image/webp"
           class="form-control @error('imagen') is-invalid @enderror">

    <div class="form-text">
        JPG, PNG o WEBP. Máximo 5 MB y dimensiones mínimas de 300 x 300 píxeles.
    </div>

    @error('imagen')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if(isset($producto) && $producto->imagen_path)
        <div class="mt-3">
            <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($producto->imagen_path) }}"
                 alt="Imagen principal de {{ $producto->nombre }}"
                 class="img-thumbnail"
                 style="max-width: 240px; max-height: 180px; object-fit: contain;">

            <p class="form-text mb-0">
                Si seleccionas otra imagen principal, reemplazará la actual.
            </p>
        </div>
    @endif
</div>

<div class="mb-3">
    <label for="imagenes" class="form-label">
        Fotografías adicionales del producto
    </label>

    <input id="imagenes" name="imagenes[]" type="file"
           accept="image/jpeg,image/png,image/webp"
           multiple
           class="form-control @error('imagenes') is-invalid @enderror @error('imagenes.*') is-invalid @enderror">

    <div class="form-text">
        Puedes seleccionar hasta 10 imágenes adicionales.
        Formatos JPG, PNG o WEBP. Máximo 5 MB por imagen.
    </div>

    @error('imagenes')
        <div class="text-danger small">{{ $message }}</div>
    @enderror

    @error('imagenes.*')
        <div class="text-danger small">{{ $message }}</div>
    @enderror

    @if(isset($producto) && $producto->imagenes->count())
        <div class="mt-3">
            <p class="fw-bold">Fotografías adicionales actuales:</p>

            <div class="d-flex flex-wrap gap-3">
                @foreach($producto->imagenes as $imagen)
                    <div class="border rounded p-2">
                        <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($imagen->imagen_path) }}"
                             alt="Fotografía adicional"
                             class="img-thumbnail"
                             style="width: 140px; height: 120px; object-fit: contain;">
                        <p class="small mb-0">Imagen {{ $loop->iteration }}</p>
                    </div>
                @endforeach
            </div>

            <p class="form-text">
                Las fotografías existentes se conservan al agregar nuevas.
            </p>
        </div>
    @endif
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="precio" class="form-label">Precio</label>
        <input id="precio" name="precio" type="number"
               step="0.01" min="0.01"
               class="form-control @error('precio') is-invalid @enderror"
               value="{{ old('precio', $producto->precio ?? '') }}" required>
        @error('precio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="existencia" class="form-label">Existencia</label>
        <input id="existencia" name="existencia" type="number"
               min="0"
               class="form-control @error('existencia') is-invalid @enderror"
               value="{{ old('existencia', $producto->existencia ?? 0) }}" required>
        @error('existencia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<fieldset class="mb-3">
    <legend class="form-label">Categorías</legend>

    @foreach($categorias as $categoria)
        <label class="form-check">
            <input class="form-check-input" type="checkbox"
                   name="categorias[]"
                   value="{{ $categoria->id }}"
                   @checked(in_array($categoria->id, old('categorias', isset($producto) ? $producto->categorias->modelKeys() : [])))>
            {{ $categoria->nombre }}
        </label>
    @endforeach

    @error('categorias.*')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</fieldset>
