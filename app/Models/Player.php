<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'club_id',
        'name',
        'position',
        'nationality',
        'age',
        'strongest_foot',
        'market_value',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }
}
