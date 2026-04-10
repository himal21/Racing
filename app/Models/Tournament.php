<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    protected $fillable = [
        'tournament_name', 'category_id', 'venue', 'start_date', 
        'end_date', 'entry_fee', 'total_laps', 'tournament_rules', 'status'
    ];

    public function category()
    {
        return $this->belongsTo(RacingCategory::class, 'category_id');
    }

    public function raceSchedules()
    {
        return $this->hasMany(RaceSchedule::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function leaderboards()
    {
        return $this->hasMany(Leaderboard::class);
    }
}
