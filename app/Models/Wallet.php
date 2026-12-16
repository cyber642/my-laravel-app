<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $table = 'wallet_top_ups';

    protected $fillable = ['payment_key', 'user_id', 'amount'];
    protected $casts = ['amount' => 'decimal:2'];
}
