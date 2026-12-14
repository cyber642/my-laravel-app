<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Place extends Model
{
    use HasFactory;

    protected $table = 'places';
    public const CLEANING_MINUTES = 10;
    protected $fillable = [
        'number',
        'zone',
        'cpu',
        'gpu',
        'ram_gb',
        'status',
    ];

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

    public function currentStatus()
    {
        if ($this->status !== 'available') {
            return $this->status;
        }

        $now = now();

        $booking = $this->bookings()
            ->where('status', '!=', 'cancelled')
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>', $now->copy()->subMinutes(self::CLEANING_MINUTES))
            ->exists();

        if ($booking) {
            return 'occupied';
        }

        $block = $this->blocks()
            ->where('start_at', '<=', $now)
            ->where('end_at', '>', $now)
            ->exists();

        if ($block) {
            return 'maintenance';
        }

        return 'available';
    }

}
