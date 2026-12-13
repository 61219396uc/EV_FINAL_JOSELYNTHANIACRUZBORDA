@extends('layouts.app')
@section('title', 'Editar categoría')
@section('content')
<h1 class="h3 mb-3">Editar categoría</h1>
<form method="POST" action="{{ route('categories.update', $category) }}" class="card card-body shadow-sm">@method('PUT')@include('categories._form')</form>
@endsection
