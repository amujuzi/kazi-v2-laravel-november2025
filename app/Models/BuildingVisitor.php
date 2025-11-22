<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ShiftTransaction; // Added this line

class BuildingVisitor extends Model
{
    protected $fillable = ['shift_trans_id', 'visitor_name', 'visitor_id_info', 'company', 'visit_reason', 'sign_in_time', 'sign_out_time', 'status', 'contact_number', 'work_permit'];

    protected $casts = [
        'sign_in_time' => 'datetime',
        'sign_out_time' => 'datetime',
    ];

    public function shiftTransaction()
    {
        return $this->belongsTo(ShiftTransaction::class, 'shift_trans_id');
    }
}
