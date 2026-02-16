<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $table = 'teams';
    
    protected $fillable = [
        'name',
        'email',
        'team_slug',
        'description',
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean'
    ];
    
    /**
     * Get the studies for this team
     */
    public function studies(): HasMany
    {
        return $this->hasMany(Study::class);
    }
}