<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use mysql_xdevapi\Table;

class Tariff extends Model
{
    use HasFactory;

    protected $guarded = false;
    protected $table = 'tariffs';

    public function bookings(){
        return $this->hasMany(Booking::class, 'tariff_id', 'id');
    }

}
