<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['name', 'city', 'date', 'status'];
    
    public function results()
    {
        return $this->hasMany(Result::class);
    }
}
