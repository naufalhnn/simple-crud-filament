<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    protected $fillable = [
        'league_id',
        'name',
        'valuation'
    ];

    public function league()
    {
        return $this->belongsTo(League::class);
    }

    public function players()
    {
        return $this->hasMany(Player::class);
    }

    public function club_titles()
    {
        return $this->hasMany(ClubTitle::class);
    }

    public function titles()
    {
        return $this->belongsToMany(Title::class, 'club_titles')->withPivot('winning_year')->withTimestamps();
    }
}
