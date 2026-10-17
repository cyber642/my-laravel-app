<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use HasFactory;

    protected $table = 'places';
    protected $guarded = false;

    protected $fillable = [
        'number',
        'zone',
        'cpu',
        'gpu',
        'ram_gb',
        'price_per_hour',
        'status',
    ];
}
