@extends('layouts.app')
@section('title', 'Editar organización')
@section('content')
<h1 class="h3 mb-3">Editar organización</h1>
<form method="POST" action="{{ route('organizations.update', $organization) }}" class="card card-body shadow-sm">@method('PUT')@include('organizations._form')</form>
@endsection
