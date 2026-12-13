@extends('layouts.app')
@section('title', 'Panel')
@section('content')
<h1 class="h3 mb-4">Hola, {{ auth()->user()->name }}</h1>
<div class="row g-3 mb-4">
    @foreach($stats as $label => $value)
        <div class="col-6 col-md-3"><div class="card shadow-sm text-center"><div class="card-body">
            <div class="display-6 text-success">{{ $value }}</div><div class="small text-muted">{{ $label }}</div>
        </div></div></div>
    @endforeach
</div>
@can('create', \App\Models\Donation::class)
    <a href="{{ route('donations.create') }}" class="btn btn-success">+ Publicar donación</a>
@endcan
<a href="{{ route('donations.index') }}" class="btn btn-outline-success">Ver donaciones</a>
@if(auth()->user()->hasRole('organization') && ! auth()->user()->organization)
    <a href="{{ route('organizations.create') }}" class="btn btn-warning">Completar datos de mi organización</a>
@endif
@endsection
