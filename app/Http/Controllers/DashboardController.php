<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;;

class DashboardController extends Controller
{
        public function index()
    {
        $totalVehicles = Vehicle::count();
        $availableVehicles = Vehicle::where('status', 'tersedia')->count();
        $usedVehicles = Vehicle::where('status', 'dipakai')->count();

        // grafik pemakaian kendaraan
        $vehicleUsage = DB::table('reservations')
            ->join('vehicles', 'reservations.vehicle_id', '=', 'vehicles.id')
            ->select('vehicles.name', DB::raw('count(reservations.id) as total'))
            ->groupBy('vehicles.name')
            ->get();

        return view('dashboard', compact(
            'totalVehicles',
            'availableVehicles',
            'usedVehicles',
            'vehicleUsage'
        ));
    }
}