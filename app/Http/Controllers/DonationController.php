<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Donation;
use App\Models\PickupPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** CRUD de donaciones + acciones del flujo (reservar, recoger, entregar). */
class DonationController extends Controller
{
    public function index(Request $request)
    {
        Donation::expireOverdue();
        $user = $request->user();
        $query = Donation::with(['category', 'donor', 'organization', 'volunteer'])->latest();

        // Cada rol ve solo lo que le corresponde
        switch ($user->role) {
            case 'donor':
                $query->where('donor_id', $user->id);
                break;
            case 'organization':
                $orgId = $user->organization?->id;
                $query->where(function ($w) use ($orgId) {
                    $w->where('status', 'published');
                    if ($orgId) {
                        $w->orWhere('organization_id', $orgId);
                    }
                });
                break;
            case 'volunteer':
                $query->where(function ($w) use ($user) {
                    $w->where(fn ($x) => $x->where('status', 'reserved')->whereNull('volunteer_id'))
                      ->orWhere('volunteer_id', $user->id);
                });
                break;
        }

        $query->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->q.'%'))
              ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id));

        return view('donations.index', [
            'donations' => $query->paginate(10)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        Gate::authorize('create', Donation::class);

        return view('donations.create', $this->formData(new Donation(['unit' => 'kg', 'delivery_method' => 'recojo_tienda'])));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Donation::class);
        $data = $this->validated($request);
        $data['donor_id'] = $request->user()->id;
        $data['status'] = 'published';

        Donation::create($data);

        return redirect()->route('donations.index')->with('ok', 'Donación publicada correctamente.');
    }

    public function show(Request $request, Donation $donation)
    {
        $donation->load(['category', 'donor', 'organization.user', 'volunteer', 'pickupPoint']);
        $user = $request->user();

        // Privacidad: los datos de contacto solo se muestran a las partes involucradas
        $involved = $user->hasRole('admin')
            || $donation->donor_id === $user->id
            || $donation->volunteer_id === $user->id
            || ($donation->organization && $donation->organization->user_id === $user->id);

        return view('donations.show', compact('donation', 'involved'));
    }

    public function edit(Donation $donation)
    {
        Gate::authorize('update', $donation);

        return view('donations.edit', $this->formData($donation));
    }

    public function update(Request $request, Donation $donation)
    {
        Gate::authorize('update', $donation);
        $donation->update($this->validated($request));

        return redirect()->route('donations.show', $donation)->with('ok', 'Donación actualizada.');
    }

    public function destroy(Donation $donation)
    {
        Gate::authorize('delete', $donation);
        $donation->delete();

        return redirect()->route('donations.index')->with('ok', 'Donación eliminada.');
    }

    // ---- Acciones del flujo ----

    public function reserve(Request $request, Donation $donation)
    {
        Gate::authorize('reserve', $donation);

        // Actualización atómica: evita que dos organizaciones reserven a la vez
        $done = Donation::whereKey($donation->id)->where('status', 'published')
            ->update(['organization_id' => $request->user()->organization->id, 'status' => 'reserved']);
        abort_unless($done, 409, 'Esta donación ya fue reservada.');

        return back()->with('ok', 'Donación reservada. Un voluntario podrá recogerla.');
    }

    public function take(Request $request, Donation $donation)
    {
        Gate::authorize('take', $donation);

        $done = Donation::whereKey($donation->id)->where('status', 'reserved')->whereNull('volunteer_id')
            ->update(['volunteer_id' => $request->user()->id, 'status' => 'on_the_way']);
        abort_unless($done, 409, 'Otro voluntario ya tomó esta entrega.');

        return back()->with('ok', 'Entrega asignada a ti. ¡Gracias por ayudar!');
    }

    public function deliver(Donation $donation)
    {
        Gate::authorize('deliver', $donation);
        $donation->update(['status' => 'delivered']);

        return back()->with('ok', 'Entrega confirmada. ¡Alimentos rescatados!');
    }

    // ---- Helpers ----

    private function formData(Donation $donation): array
    {
        return [
            'donation' => $donation,
            'categories' => Category::orderBy('name')->get(),
            'points' => PickupPoint::with('organization')
                ->whereHas('organization', fn ($q) => $q->where('verified', true))->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category_id' => ['required', 'exists:categories,id'],
            'quantity' => ['required', 'numeric', 'min:0.1', 'max:99999'],
            'unit' => ['required', Rule::in(Donation::UNITS)],
            'expires_at' => ['required', 'date', 'after_or_equal:today'],
            'pickup_address' => ['required', 'string', 'max:255'],
            'delivery_method' => ['required', Rule::in(array_keys(Donation::DELIVERY_METHODS))],
            'pickup_point_id' => ['nullable', 'exists:pickup_points,id'],
        ]);
    }
}
