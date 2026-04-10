<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RaceSchedule extends Model
{
    protected $fillable = [
        'tournament_id', 'race_title', 'race_date', 'start_time', 
        'end_time', 'track_name', 'round_type', 'status'
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function raceResults()
    {
        return $this->hasMany(RaceResult::class);
    }
}
