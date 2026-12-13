@extends('layouts.app')
@section('title', 'Registrar organización')
@section('content')
<h1 class="h3 mb-3">Registrar organización</h1>
<form method="POST" action="{{ route('organizations.store') }}" class="card card-body shadow-sm">@include('organizations._form')</form>
@endsection
