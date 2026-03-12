<?php

namespace App\Exports;

use App\Models\Reservation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReservationExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Reservation::select(
            'id',
            'vehicle_id',
            'driver_id',
            'requester_name',
            'destination',
            'start_date',
            'end_date',
            'status'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Vehicle ID',
            'Driver ID',
            'Requester',
            'Destination',
            'Start Date',
            'End Date',
            'Status'
        ];
    }
}