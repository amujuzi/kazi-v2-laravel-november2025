<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $fillable = ['shift_trans_id', 'requester_name', 'requester_netid', 'location', 'issue_type', 'description', 'priority', 'status'];

    public function shiftTransaction()
    {
        return $this->belongsTo(ShiftTransaction::class, 'shift_trans_id');
    }
}
