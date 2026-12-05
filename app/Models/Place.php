<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Place extends Model
{
    use HasFactory;

    protected $table = 'places';
    protected $guarded = false;

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'place_id', 'id');
    }

    public function games()
    {
        return $this->belongsToMany(Game::class, 'game_places', 'place_id', 'game_id');
    }

    public function blocks(){
        return $this->hasMany(PlaceBlock::class, 'place_id', 'id');
    }

}
