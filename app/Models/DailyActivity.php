<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyActivity extends Model
{
    protected $fillable = ['shift_trans_id', 'user_id', 'activity_type', 'details', 'vehicle_info'];

    protected $casts = [
        'vehicle_info' => 'array',
    ];

    public function shiftTransaction()
    {
        return $this->belongsTo(ShiftTransaction::class, 'shift_trans_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
