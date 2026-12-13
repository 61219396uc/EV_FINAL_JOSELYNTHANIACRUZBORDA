@csrf
<div class="mb-3"><label class="form-label">Nombre de la organización</label>
    <input name="name" class="form-control" value="{{ old('name', $organization->name) }}" required></div>
<div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">RUC (11 dígitos, opcional)</label>
        <input name="ruc" maxlength="11" class="form-control" value="{{ old('ruc', $organization->ruc) }}"></div>
    <div class="col-md-6 mb-3"><label class="form-label">Distrito</label>
        <input name="district" class="form-control" value="{{ old('district', $organization->district) }}"></div>
</div>
<div class="mb-3"><label class="form-label">Dirección</label>
    <input name="address" class="form-control" value="{{ old('address', $organization->address) }}" required></div>
<button class="btn btn-success">Guardar</button>
<a href="{{ route('organizations.index') }}" class="btn btn-link">Cancelar</a>
