<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RacingCategory extends Model
{
    protected $fillable = ['category_name', 'description', 'rules', 'status'];

    public function tournaments()
    {
        return $this->hasMany(Tournament::class, 'category_id');
    }

    public function teams()
    {
        return $this->hasMany(Team::class, 'category_id');
    }
}
