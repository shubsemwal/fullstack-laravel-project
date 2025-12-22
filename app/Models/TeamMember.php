<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'team_id',
        'name',
        'photo',
        'position',
        'linkedin_profile',
    ];

    // Relationship: One member belongs to a team
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
