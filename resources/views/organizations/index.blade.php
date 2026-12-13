@extends('layouts.app')
@section('title', 'Organizaciones')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Organizaciones sociales</h1>
    @can('create', \App\Models\Organization::class)<a href="{{ route('organizations.create') }}" class="btn btn-success">+ Registrar</a>@endcan
</div>
<div class="table-responsive bg-white shadow-sm rounded">
<table class="table align-middle mb-0">
    <thead><tr><th>Nombre</th><th>Dirección</th><th>Contacto</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    @forelse($organizations as $o)
        <tr>
            <td>{{ $o->name }}</td>
            <td>{{ $o->address }}</td>
            <td>{{ $o->user->name }}</td>
            <td><span class="badge text-bg-{{ $o->verified ? 'success' : 'warning' }}">{{ $o->verified ? 'Verificada' : 'Pendiente' }}</span></td>
            <td class="text-end">
                @can('verify', $o)
                    <form class="d-inline" method="POST" action="{{ route('organizations.verify', $o) }}">@csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-primary">{{ $o->verified ? 'Quitar verificación' : 'Verificar' }}</button></form>
                @endcan
                @can('update', $o)<a href="{{ route('organizations.edit', $o) }}" class="btn btn-sm btn-outline-secondary">Editar</a>@endcan
                @can('delete', $o)
                    <form class="d-inline" method="POST" action="{{ route('organizations.destroy', $o) }}" onsubmit="return confirm('¿Eliminar organización?')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button></form>
                @endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">Sin organizaciones registradas.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-3">{{ $organizations->links('pagination::bootstrap-5') }}</div>
@endsection
