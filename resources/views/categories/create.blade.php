@extends('layouts.app')
@section('title', 'Nueva categoría')
@section('content')
<h1 class="h3 mb-3">Nueva categoría</h1>
<form method="POST" action="{{ route('categories.store') }}" class="card card-body shadow-sm">@include('categories._form')</form>
@endsection
