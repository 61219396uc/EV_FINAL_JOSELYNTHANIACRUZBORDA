<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Donación de alimentos. Flujo de estados:
 * published -> reserved -> on_the_way -> delivered   (o expired si vence sin reservarse)
 */
class Donation extends Model
{
    protected $fillable = [
        'donor_id', 'organization_id', 'volunteer_id', 'category_id', 'pickup_point_id',
        'title', 'description', 'quantity', 'unit', 'expires_at',
        'pickup_address', 'delivery_method', 'status',
    ];

    protected function casts(): array
    {
        return ['expires_at' => 'date', 'quantity' => 'decimal:2'];
    }

    public const STATUSES = [
        'published' => ['Publicada', 'success'],
        'reserved' => ['Reservada', 'warning'],
        'on_the_way' => ['En camino', 'info'],
        'delivered' => ['Entregada', 'secondary'],
        'expired' => ['Vencida', 'danger'],
    ];

    public const UNITS = ['kg', 'unidades', 'litros', 'paquetes', 'cajas'];

    public const DELIVERY_METHODS = [
        'recojo_tienda' => 'Recojo en la tienda / panadería / mercado',
        'punto_cercano' => 'Recojo en un punto cercano (parroquia, local comunal)',
        'domicilio' => 'Entrega a domicilio por voluntario',
    ];

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0] ?? $this->status;
    }

    public function statusColor(): string
    {
        return self::STATUSES[$this->status][1] ?? 'secondary';
    }

    /** Marca como vencidas las donaciones publicadas cuya fecha ya pasó. */
    public static function expireOverdue(): void
    {
        static::where('status', 'published')->whereDate('expires_at', '<', now()->toDateString())
            ->update(['status' => 'expired']);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'volunteer_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function pickupPoint(): BelongsTo
    {
        return $this->belongsTo(PickupPoint::class);
    }
}
