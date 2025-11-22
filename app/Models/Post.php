<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['name', 'location', 'post_group', 'computer_id', 'status'];

    public function shiftTransactions()
    {
        return $this->hasMany(ShiftTransaction::class);
    }
}
