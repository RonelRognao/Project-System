<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
use HasFactory; 

    protected $fillable = ['title', 'description', 'start_time', 'end_time', 'status'];

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function candidates()
    {
        return $this->hasManyThrough(Candidate::class, Position::class);
    }

    public function getDynamicStatusAttribute()
    {
        $now = now(); 

        if ($now->lt($this->start_time)) {
            return 'UPCOMING';
        } elseif ($now->between($this->start_time, $this->end_time)) {
            return 'ACTIVE';
        } else {
            return 'COMPLETED';
        }
    }

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];
}
