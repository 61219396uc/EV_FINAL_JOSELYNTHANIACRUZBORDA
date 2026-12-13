@extends('layouts.app')
@section('title', 'Donaciones')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Donaciones</h1>
    @can('create', \App\Models\Donation::class)<a href="{{ route('donations.create') }}" class="btn btn-success">+ Nueva</a>@endcan
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por título"></div>
    <div class="col-md-4"><select name="category_id" class="form-select">
        <option value="">Todas las categorías</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach
    </select></div>
    <div class="col-md-3"><button class="btn btn-outline-secondary w-100">Filtrar</button></div>
</form>
<div class="table-responsive bg-white shadow-sm rounded">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Alimento</th><th>Categoría</th><th>Cantidad</th><th>Vence</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    @forelse($donations as $d)
        <tr>
            <td>{{ $d->title }}</td>
            <td>{{ $d->category->name }}</td>
            <td>{{ rtrim(rtrim($d->quantity, '0'), '.') }} {{ $d->unit }}</td>
            <td>{{ $d->expires_at->format('d/m/Y') }}</td>
            <td><span class="badge text-bg-{{ $d->statusColor() }}">{{ $d->statusLabel() }}</span></td>
            <td class="text-end"><a href="{{ route('donations.show', $d) }}" class="btn btn-sm btn-outline-success">Ver</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No hay donaciones para mostrar.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-3">{{ $donations->links('pagination::bootstrap-5') }}</div>
@endsection
