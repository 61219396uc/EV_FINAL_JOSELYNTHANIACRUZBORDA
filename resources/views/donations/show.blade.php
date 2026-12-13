@extends('layouts.app')
@section('title', $donation->title)
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <div class="d-flex justify-content-between">
        <h1 class="h3">{{ $donation->title }}</h1>
        <span class="badge text-bg-{{ $donation->statusColor() }} align-self-start">{{ $donation->statusLabel() }}</span>
    </div>
    <p class="text-muted">{{ $donation->description }}</p>
    <dl class="row">
        <dt class="col-sm-3">Categoría</dt><dd class="col-sm-9">{{ $donation->category->name }}</dd>
        <dt class="col-sm-3">Cantidad</dt><dd class="col-sm-9">{{ rtrim(rtrim($donation->quantity, '0'), '.') }} {{ $donation->unit }}</dd>
        <dt class="col-sm-3">Vence</dt><dd class="col-sm-9">{{ $donation->expires_at->format('d/m/Y') }}</dd>
        <dt class="col-sm-3">Modalidad</dt><dd class="col-sm-9">{{ \App\Models\Donation::DELIVERY_METHODS[$donation->delivery_method] }}</dd>
        <dt class="col-sm-3">Dirección de recojo</dt><dd class="col-sm-9">{{ $donation->pickup_address }}</dd>
        @if($donation->pickupPoint)
            <dt class="col-sm-3">Punto cercano</dt><dd class="col-sm-9">{{ $donation->pickupPoint->name }} — {{ $donation->pickupPoint->address }}</dd>
        @endif
        <dt class="col-sm-3">Donante</dt><dd class="col-sm-9">{{ $donation->donor->name }}</dd>
        @if($donation->organization)
            <dt class="col-sm-3">Organización</dt><dd class="col-sm-9">{{ $donation->organization->name }}</dd>
        @endif
        @if($donation->volunteer)
            <dt class="col-sm-3">Voluntario</dt><dd class="col-sm-9">{{ $donation->volunteer->name }}</dd>
        @endif
    </dl>

    {{-- Contacto por WhatsApp: solo para las partes involucradas (privacidad) --}}
    @if($involved)
        @php $msg = 'Hola, te escribo por la donación "'.$donation->title.'" en FoodBridge.'; @endphp
        <div class="mb-3">
            @foreach([['Donante', $donation->donor], ['Organización', $donation->organization?->user], ['Voluntario', $donation->volunteer]] as [$label, $person])
                @if($person && $person->id !== auth()->id() && $person->whatsappUrl())
                    <a class="btn btn-sm btn-outline-success me-1" target="_blank" rel="noopener" href="{{ $person->whatsappUrl($msg) }}">💬 WhatsApp {{ $label }}</a>
                @endif
            @endforeach
        </div>
    @endif

    <div class="d-flex flex-wrap gap-2">
        @can('reserve', $donation)
            <form method="POST" action="{{ route('donations.reserve', $donation) }}">@csrf<button class="btn btn-success">Reservar para mi organización</button></form>
        @endcan
        @can('take', $donation)
            <form method="POST" action="{{ route('donations.take', $donation) }}">@csrf<button class="btn btn-success">Me encargo de la entrega</button></form>
        @endcan
        @can('deliver', $donation)
            <form method="POST" action="{{ route('donations.deliver', $donation) }}">@csrf<button class="btn btn-primary">Confirmar entrega</button></form>
        @endcan
        @can('update', $donation)
            <a href="{{ route('donations.edit', $donation) }}" class="btn btn-outline-secondary">Editar</a>
        @endcan
        @can('delete', $donation)
            <form method="POST" action="{{ route('donations.destroy', $donation) }}" onsubmit="return confirm('¿Eliminar esta donación?')">@csrf @method('DELETE')
                <button class="btn btn-outline-danger">Eliminar</button></form>
        @endcan
        <a href="{{ route('donations.index') }}" class="btn btn-link">Volver</a>
    </div>
</div></div>
@endsection
