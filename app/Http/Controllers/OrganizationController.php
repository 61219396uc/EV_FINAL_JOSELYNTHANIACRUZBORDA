<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/** CRUD de organizaciones sociales + verificación por el administrador. */
class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $organizations = Organization::with('user')
            ->when(! $user->hasRole('admin'), fn ($q) => $q->where(fn ($w) => $w->where('verified', true)->orWhere('user_id', $user->id)))
            ->latest()->paginate(10);

        return view('organizations.index', compact('organizations'));
    }

    public function create()
    {
        Gate::authorize('create', Organization::class);

        return view('organizations.create', ['organization' => new Organization()]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Organization::class);
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $data['verified'] = false;
        Organization::create($data);

        return redirect()->route('organizations.index')->with('ok', 'Organización registrada. Un administrador la verificará.');
    }

    public function edit(Organization $organization)
    {
        Gate::authorize('update', $organization);

        return view('organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        Gate::authorize('update', $organization);
        $organization->update($this->validated($request));

        return redirect()->route('organizations.index')->with('ok', 'Organización actualizada.');
    }

    public function destroy(Organization $organization)
    {
        Gate::authorize('delete', $organization);
        $organization->delete();

        return redirect()->route('organizations.index')->with('ok', 'Organización eliminada.');
    }

    public function verify(Organization $organization)
    {
        Gate::authorize('verify', $organization);
        $organization->update(['verified' => ! $organization->verified]);

        return back()->with('ok', 'Estado de verificación actualizado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'ruc' => ['nullable', 'digits:11'],
            'address' => ['required', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
