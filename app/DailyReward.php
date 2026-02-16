<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DailyReward extends Model
{
    public $timestamps = false; 

    protected $casts = [
        'reward_date' => 'date',
    ];

    protected $fillable = [
        'user_id',
        'reward_date',
        'today_points',
        'total_points',
        'spin_status',
        'reward_completed'
    ];
}

