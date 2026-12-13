@extends('layouts.app')
@section('title', 'Nuevo punto de recojo')
@section('content')
<h1 class="h3 mb-3">Nuevo punto de recojo</h1>
<form method="POST" action="{{ route('pickup-points.store') }}" class="card card-body shadow-sm">@include('pickup_points._form')</form>
@endsection
