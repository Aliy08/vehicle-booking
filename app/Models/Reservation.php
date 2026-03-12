<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'vehicle_id',
        'driver_id',
        'requester_name',
        'destination',
        'start_date',
        'end_date',
        'status',
        'created_by',
        'approval_manager',
        'approval_admin'
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}