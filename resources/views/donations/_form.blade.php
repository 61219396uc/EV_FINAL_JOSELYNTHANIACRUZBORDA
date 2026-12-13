@csrf
<div class="row">
    <div class="col-md-8 mb-3"><label class="form-label">Alimento / título</label>
        <input name="title" class="form-control" value="{{ old('title', $donation->title) }}" required></div>
    <div class="col-md-4 mb-3"><label class="form-label">Categoría</label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $donation->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
        </select></div>
</div>
<div class="mb-3"><label class="form-label">Descripción (estado, presentación, etc.)</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', $donation->description) }}</textarea></div>
<div class="row">
    <div class="col-md-3 mb-3"><label class="form-label">Cantidad</label>
        <input type="number" step="0.1" min="0.1" name="quantity" class="form-control" value="{{ old('quantity', $donation->quantity) }}" required></div>
    <div class="col-md-3 mb-3"><label class="form-label">Unidad</label>
        <select name="unit" class="form-select">
            @foreach(\App\Models\Donation::UNITS as $u)<option @selected(old('unit', $donation->unit) === $u)>{{ $u }}</option>@endforeach
        </select></div>
    <div class="col-md-6 mb-3"><label class="form-label">Fecha de vencimiento</label>
        <input type="date" name="expires_at" min="{{ now()->toDateString() }}" class="form-control" value="{{ old('expires_at', optional($donation->expires_at)->format('Y-m-d')) }}" required></div>
</div>
<div class="mb-3"><label class="form-label">Dirección de recojo</label>
    <input name="pickup_address" class="form-control" value="{{ old('pickup_address', $donation->pickup_address) }}" required></div>
<div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">Modalidad de entrega</label>
        <select name="delivery_method" class="form-select">
            @foreach(\App\Models\Donation::DELIVERY_METHODS as $k => $l)<option value="{{ $k }}" @selected(old('delivery_method', $donation->delivery_method) === $k)>{{ $l }}</option>@endforeach
        </select></div>
    <div class="col-md-6 mb-3"><label class="form-label">Punto de recojo cercano (opcional)</label>
        <select name="pickup_point_id" class="form-select">
            <option value="">— Ninguno —</option>
            @foreach($points as $p)<option value="{{ $p->id }}" @selected(old('pickup_point_id', $donation->pickup_point_id) == $p->id)>{{ $p->name }} ({{ $p->organization->name }})</option>@endforeach
        </select></div>
</div>
<button class="btn btn-success">Guardar</button>
<a href="{{ route('donations.index') }}" class="btn btn-link">Cancelar</a>
