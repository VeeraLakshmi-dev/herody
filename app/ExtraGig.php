<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ExtraGig extends Model

{
    protected $fillable = [
        'emp_id', 'name', 'description', 'link'
    ];
    
    public function employer()
{
    return $this->belongsTo(\App\Employer::class, 'emp_id');
}

}
