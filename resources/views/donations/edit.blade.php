@extends('layouts.app')
@section('title', 'Editar donación')
@section('content')
<h1 class="h3 mb-3">Editar donación</h1>
<form method="POST" action="{{ route('donations.update', $donation) }}" class="card card-body shadow-sm">
    @method('PUT')
    @include('donations._form')
</form>
@endsection
