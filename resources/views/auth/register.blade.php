@extends('layouts.app')
@section('title', 'Registro')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
    <div class="card shadow-sm"><div class="card-body">
        <h2 class="h4 mb-3">Crear cuenta</h2>
        <form method="POST" action="{{ url('/register') }}">@csrf
            <div class="mb-3"><label class="form-label">Nombre completo o del negocio</label>
                <input name="name" value="{{ old('name') }}" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Correo</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Celular (para avisos por WhatsApp)</label>
                <input name="phone" value="{{ old('phone') }}" class="form-control" placeholder="9XXXXXXXX" required></div>
            <div class="mb-3"><label class="form-label">¿Cómo participarás?</label>
                <select name="role" class="form-select" required>
                    @foreach(\App\Models\User::ROLES as $key => $label)
                        <option value="{{ $key }}" @selected(old('role') === $key)>{{ $label }}</option>
                    @endforeach
                </select></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Contraseña (mín. 8)</label>
                    <input type="password" name="password" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Confirmar</label>
                    <input type="password" name="password_confirmation" class="form-control" required></div>
            </div>
            <button class="btn btn-success w-100">Registrarme</button>
        </form>
    </div></div>
</div></div>
@endsection
