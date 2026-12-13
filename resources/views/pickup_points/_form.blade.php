@csrf
<div class="mb-3"><label class="form-label">Nombre del punto</label>
    <input name="name" class="form-control" value="{{ old('name', $point->name) }}" required></div>
<div class="mb-3"><label class="form-label">Dirección</label>
    <input name="address" class="form-control" value="{{ old('address', $point->address) }}" required></div>
<div class="mb-3"><label class="form-label">Referencia</label>
    <input name="reference" class="form-control" value="{{ old('reference', $point->reference) }}"></div>
<button class="btn btn-success">Guardar</button>
<a href="{{ route('pickup-points.index') }}" class="btn btn-link">Cancelar</a>
