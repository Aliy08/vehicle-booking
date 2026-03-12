<?php

namespace App\Http\Controllers;
use App\Exports\ReservationExport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Vehicle;
use App\Models\Driver;

class ReservationController extends Controller
{
    // List semua reservation
    public function index()
    {
        $reservations = Reservation::with(['vehicle', 'driver', 'user'])->get();
        return view('reservations.index', compact('reservations'));
    }

    // Form buat reservation baru
    public function create()
    {
        $vehicles = Vehicle::all();
        $drivers = Driver::all();
        return view('reservations.create', compact('vehicles', 'drivers'));
    }

    // Simpan reservation baru
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required',
            'driver_id' => 'required',
            'requester_name' => 'required',
            'destination' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        Reservation::create([
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'requester_name' => $request->requester_name,
            'destination' => $request->destination,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reservation created');
    }

    // Approve manager atau admin
    public function approve(Reservation $reservation)
    {
        $userRole = auth()->user()->role;

        if ($userRole == 'manager' && !$reservation->approval_manager) {
            $reservation->approval_manager = 'approved';
        } elseif ($userRole == 'admin' && !$reservation->approval_admin) {
            $reservation->approval_admin = 'approved';
        } else {
            return back()->with('info', 'You already approved or not allowed.');
        }

        $this->updateFinalStatus($reservation);
        return back()->with('success', 'Reservation updated.');
    }

    // Reject manager atau admin
    public function reject(Reservation $reservation)
    {
        $userRole = auth()->user()->role;

        if ($userRole == 'manager' && !$reservation->approval_manager) {
            $reservation->approval_manager = 'rejected';
        } elseif ($userRole == 'admin' && !$reservation->approval_admin) {
            $reservation->approval_admin = 'rejected';
        } else {
            return back()->with('info', 'You already rejected or not allowed.');
        }

        $this->updateFinalStatus($reservation);
        return back()->with('success', 'Reservation updated.');
    }

    // Update status final jika kedua level sudah action
    private function updateFinalStatus(Reservation $reservation)
    {
        if ($reservation->approval_manager && $reservation->approval_admin) {
            if ($reservation->approval_manager == 'approved' && $reservation->approval_admin == 'approved') {
                $reservation->status = 'approved';
            } else {
                $reservation->status = 'rejected';
            }
        }
        $reservation->save();
    }

        public function export()
    {
        return Excel::download(new ReservationExport, 'laporan_reservasi.xlsx');
    }

    // Method CRUD lainnya (show, edit, update, destroy) bisa ditambah sesuai kebutuhan
    public function show($id) {}
    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}