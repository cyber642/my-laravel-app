<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $table = 'games';
    protected $guarded = false;

    public function places()
    {
        return $this->belongsToMany(Place::class, 'game_places', 'game_id', 'place_id');
    }

}
