<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceHistory extends Model
{
    protected $fillable = [
        'user_id', 'tournament_id', 'race_schedule_id', 'performance_notes',
        'average_speed', 'total_time', 'achievements'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function schedule()
    {
        return $this->belongsTo(RaceSchedule::class, 'race_schedule_id');
    }
}
