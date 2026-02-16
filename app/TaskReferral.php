<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TaskReferral extends Model
{
    protected $fillable = ['campaign_description_id', 'user_id', 'referral_code'];
}
