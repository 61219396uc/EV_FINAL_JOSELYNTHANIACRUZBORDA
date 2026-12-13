@csrf
<div class="mb-3"><label class="form-label">Nombre</label>
    <input name="name" class="form-control" value="{{ old('name', $category->name) }}" required></div>
<button class="btn btn-success">Guardar</button>
<a href="{{ route('categories.index') }}" class="btn btn-link">Cancelar</a>
