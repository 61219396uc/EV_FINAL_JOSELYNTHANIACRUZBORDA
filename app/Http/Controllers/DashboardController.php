<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        Donation::expireOverdue();
        $u = $request->user();

        $stats = match ($u->role) {
            'admin' => [
                'Usuarios' => User::count(),
                'Organizaciones por verificar' => Organization::where('verified', false)->count(),
                'Donaciones totales' => Donation::count(),
                'Donaciones entregadas' => Donation::where('status', 'delivered')->count(),
                'Kg rescatados' => (float) Donation::where('status', 'delivered')->where('unit', 'kg')->sum('quantity'),
            ],
            'donor' => [
                'Mis donaciones' => $u->donations()->count(),
                'Publicadas' => $u->donations()->where('status', 'published')->count(),
                'Entregadas' => $u->donations()->where('status', 'delivered')->count(),
                'Vencidas sin entregar' => $u->donations()->where('status', 'expired')->count(),
            ],
            'organization' => [
                'Disponibles para reservar' => Donation::where('status', 'published')->count(),
                'Reservadas por mí' => Donation::where('organization_id', $u->organization?->id)->whereIn('status', ['reserved', 'on_the_way'])->count(),
                'Recibidas' => Donation::where('organization_id', $u->organization?->id)->where('status', 'delivered')->count(),
            ],
            default => [ // volunteer
                'Entregas por recoger' => Donation::where('status', 'reserved')->whereNull('volunteer_id')->count(),
                'Mis entregas en curso' => $u->deliveries()->where('status', 'on_the_way')->count(),
                'Entregas completadas' => $u->deliveries()->where('status', 'delivered')->count(),
            ],
        };

        return view('dashboard', compact('stats'));
    }
}
