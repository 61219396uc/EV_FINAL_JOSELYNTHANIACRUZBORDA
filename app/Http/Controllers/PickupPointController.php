<?php

namespace App\Http\Controllers;

use App\Models\PickupPoint;
use Illuminate\Http\Request;

/** CRUD de puntos de recojo; cada organización gestiona solo los suyos. */
class PickupPointController extends Controller
{
    public function index(Request $request)
    {
        $org = $request->user()->organization;
        if (! $org) {
            return redirect()->route('organizations.create')->with('ok', 'Primero registra tu organización.');
        }

        return view('pickup_points.index', ['points' => $org->pickupPoints()->latest()->paginate(10)]);
    }

    public function create()
    {
        return view('pickup_points.create', ['point' => new PickupPoint()]);
    }

    public function store(Request $request)
    {
        $org = $request->user()->organization;
        abort_unless($org, 403);
        $org->pickupPoints()->create($this->validated($request));

        return redirect()->route('pickup-points.index')->with('ok', 'Punto de recojo creado.');
    }

    public function edit(Request $request, PickupPoint $pickupPoint)
    {
        $this->own($request, $pickupPoint);

        return view('pickup_points.edit', ['point' => $pickupPoint]);
    }

    public function update(Request $request, PickupPoint $pickupPoint)
    {
        $this->own($request, $pickupPoint);
        $pickupPoint->update($this->validated($request));

        return redirect()->route('pickup-points.index')->with('ok', 'Punto de recojo actualizado.');
    }

    public function destroy(Request $request, PickupPoint $pickupPoint)
    {
        $this->own($request, $pickupPoint);
        $pickupPoint->delete();

        return redirect()->route('pickup-points.index')->with('ok', 'Punto de recojo eliminado.');
    }

    private function own(Request $request, PickupPoint $point): void
    {
        abort_unless($point->organization_id === $request->user()->organization?->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
