<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ShiftTransaction;

class VehicleActivity extends Model
{
    protected $fillable = ['shift_trans_id', 'vehicle_number', 'driver_name', 'driver_netid', 'mileage_start', 'mileage_end', 'notes'];

    public function shiftTransaction()
    {
        return $this->belongsTo(ShiftTransaction::class, 'shift_trans_id');
    }
}
