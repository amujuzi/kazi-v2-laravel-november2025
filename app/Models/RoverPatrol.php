<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoverPatrol extends Model
{
    protected $fillable = ['shift_trans_id', 'patrol_area', 'status', 'remarks'];

    public function shiftTransaction()
    {
        return $this->belongsTo(ShiftTransaction::class, 'shift_trans_id');
    }
}
