<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingProposal extends Model
{
    protected $fillable = [
        'fighter_id',
        'discipline_id',
        'date',
        'time_from',
        'time_to',
        'note',
        'status',
        'coach_id',
        'training_id'
    ];

    public function fighter()
    {
        return $this->belongsTo(User::class, 'fighter_id');
    }

    public function discipline()
    {
        return $this->belongsTo(Discipline::class);
    }

    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function training()
    {
        return $this->belongsTo(Training::class);
    }
}