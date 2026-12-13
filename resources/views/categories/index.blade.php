@extends('layouts.app')
@section('title', 'Categorías')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Categorías de alimentos</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-success">+ Nueva</a>
</div>
<div class="table-responsive bg-white shadow-sm rounded">
<table class="table align-middle mb-0">
    <thead><tr><th>Nombre</th><th>Donaciones</th><th></th></tr></thead>
    <tbody>
    @foreach($categories as $c)
        <tr><td>{{ $c->name }}</td><td>{{ $c->donations_count }}</td>
            <td class="text-end">
                <a href="{{ route('categories.edit', $c) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                <form class="d-inline" method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('¿Eliminar categoría?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button></form>
            </td></tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
