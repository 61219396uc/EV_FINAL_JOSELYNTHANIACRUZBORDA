@extends('layouts.app')
@section('title', 'Puntos de recojo')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Mis puntos de recojo</h1>
    <a href="{{ route('pickup-points.create') }}" class="btn btn-success">+ Nuevo</a>
</div>
<div class="table-responsive bg-white shadow-sm rounded">
<table class="table align-middle mb-0">
    <thead><tr><th>Nombre</th><th>Dirección</th><th>Referencia</th><th></th></tr></thead>
    <tbody>
    @forelse($points as $p)
        <tr><td>{{ $p->name }}</td><td>{{ $p->address }}</td><td>{{ $p->reference }}</td>
            <td class="text-end">
                <a href="{{ route('pickup-points.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                <form class="d-inline" method="POST" action="{{ route('pickup-points.destroy', $p) }}" onsubmit="return confirm('¿Eliminar punto?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button></form>
            </td></tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted py-4">Aún no tienes puntos de recojo.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-3">{{ $points->links('pagination::bootstrap-5') }}</div>
@endsection
