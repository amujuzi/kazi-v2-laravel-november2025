<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = ['type', 'start_time', 'end_time'];

    public function shiftTransactions()
    {
        return $this->hasMany(ShiftTransaction::class);
    }
}
