<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClubTitle extends Model
{
    protected $fillable = [
        'club_id',
        'title_id',
        'winning_year',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    public function title()
    {
        return $this->belongsTo(Title::class);
    }
}
