<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tariff extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = ['is_night' => 'boolean'];

    protected $guarded = false;
    protected $table = 'tariffs';

    public function bookings(){
        return $this->hasMany(Booking::class, 'tariff_id', 'id');
    }

}
