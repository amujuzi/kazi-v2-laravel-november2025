<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lockout extends Model
{
    protected $fillable = ['shift_trans_id', 'room', 'requester_name', 'requester_netid', 'responding_officer_id', 'details'];

    public function shiftTransaction()
    {
        return $this->belongsTo(ShiftTransaction::class, 'shift_trans_id');
    }

    public function respondingOfficer()
    {
        return $this->belongsTo(User::class, 'responding_officer_id');
    }
}
