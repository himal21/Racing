<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RaceResult extends Model
{
    protected $fillable = [
        'tournament_id', 'race_schedule_id', 'user_id', 'team_id',
        'lap_time', 'best_lap_time', 'penalties', 'total_points',
        'final_position', 'remarks'
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function schedule()
    {
        return $this->belongsTo(RaceSchedule::class, 'race_schedule_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
