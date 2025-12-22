<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['name'];

    // Relationship: One Team has many members
    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }
}
