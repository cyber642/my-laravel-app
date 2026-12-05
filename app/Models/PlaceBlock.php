<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlaceBlock extends Model
{
    use HasFactory;

    protected $table = 'place_blocks';

    protected $fillable = [
        'place_id',
        'block_id',
        'start_at',
        'end_at',
        'reason'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime'
    ];

    public function place(){

        return $this->belongsTo(Place::class, 'place_id', 'id');
    }

}
