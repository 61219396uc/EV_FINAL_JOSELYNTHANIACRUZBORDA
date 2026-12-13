@extends('layouts.app')
@section('title', 'Ingresar')
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
    <div class="card shadow-sm"><div class="card-body">
        <h2 class="h4 mb-3">Ingresar</h2>
        <form method="POST" action="{{ url('/login') }}">@csrf
            <div class="mb-3"><label class="form-label">Correo</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus></div>
            <div class="mb-3"><label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required></div>
            <div class="form-check mb-3"><input type="checkbox" name="remember" class="form-check-input" id="r"><label for="r" class="form-check-label">Recordarme</label></div>
            <button class="btn btn-success w-100">Ingresar</button>
        </form>
    </div></div>
</div></div>
@endsection
