<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['team_name', 'captain_id', 'category_id', 'sponsor_name', 'description', 'status'];

    public function captain()
    {
        return $this->belongsTo(User::class, 'captain_id');
    }

    public function category()
    {
        return $this->belongsTo(RacingCategory::class, 'category_id');
    }

    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }
}
