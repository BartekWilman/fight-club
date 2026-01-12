<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $fillable = [
        'room',
        'date',
        'time_from',
        'time_to',
        'discipline_id',
        'coach_id',
        'is_group',
        'note',
        'fighter_id'
    ];

    public function discipline()
    {
        return $this->belongsTo(\App\Models\Discipline::class);
    }

    public function coach()
    {
        return $this->belongsTo(\App\Models\User::class, 'coach_id');
    }

    public function fighter()
    {
        return $this->belongsTo(User::class, 'fighter_id');
    }
}
