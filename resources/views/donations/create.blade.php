@extends('layouts.app')
@section('title', 'Nueva donación')
@section('content')
<h1 class="h3 mb-3">Publicar donación</h1>
<form method="POST" action="{{ route('donations.store') }}" class="card card-body shadow-sm">
    @include('donations._form')
</form>
@endsection
