@extends('layouts.app')
@section('title', 'Editar punto de recojo')
@section('content')
<h1 class="h3 mb-3">Editar punto de recojo</h1>
<form method="POST" action="{{ route('pickup-points.update', $point) }}" class="card card-body shadow-sm">@method('PUT')@include('pickup_points._form')</form>
@endsection
