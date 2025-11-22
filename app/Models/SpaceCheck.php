<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaceCheck extends Model
{
    protected $fillable = ['shift_trans_id', 'space_name', 'status', 'comments'];

    public function shiftTransaction()
    {
        return $this->belongsTo(ShiftTransaction::class, 'shift_trans_id');
    }
}
