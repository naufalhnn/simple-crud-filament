<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Title extends Model
{
    protected $fillable = [
        'name',
        'region',
    ];

    public function clubs()
    {
        return $this->belongsToMany(Club::class, 'club_titles')->withPivot('winning_year')->withTimestamps();
    }
}
