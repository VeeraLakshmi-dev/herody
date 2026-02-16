<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Study extends Model
{
    protected $table = 'studies';
    
    protected $fillable = [
        'team_id',
        'first_name',
        'last_name',
        'tel_mobile',
        'email',
        'office',
        'form_type',
        'study_type',
        'desired_course_type',
        'country_interested',
        'departure_year',
        'utm_source',
        'utm_campaign',
        'form_campaign_text',
        'utm_medium',
        'nationality_string',
        'referral_domain',
        'partner_id'
    ];
    
    protected $casts = [
        'form_type' => 'integer',
        'partner_id' => 'integer'
    ];
    
    /**
     * Get the team that owns the study
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}