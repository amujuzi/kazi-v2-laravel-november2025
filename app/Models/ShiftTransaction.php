<?php

namespace App\Models;

use App\Models\DailyActivity;
use App\Models\Post;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ShiftTransaction extends Model
{
    protected $fillable = ['shift_id', 'post_id', 'officer_id', 'date', 'status'];

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    public function dailyActivities()
    {
        return $this->hasMany(DailyActivity::class, 'shift_trans_id');
    }
}
