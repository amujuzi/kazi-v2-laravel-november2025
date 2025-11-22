<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentGuest extends Model
{
    protected $fillable = ['shift_trans_id', 'host_name', 'host_netid', 'guest_name', 'guest_id_type', 'guest_id_number', 'sign_in_time', 'sign_out_time', 'status'];

    protected $casts = [
        'sign_in_time' => 'datetime',
        'sign_out_time' => 'datetime',
    ];

    public function shiftTransaction()
    {
        return $this->belongsTo(ShiftTransaction::class, 'shift_trans_id');
    }
}
