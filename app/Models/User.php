<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Bavix\Wallet\Interfaces\Wallet;
use Bavix\Wallet\Interfaces\WalletFloat;
use Bavix\Wallet\Traits\HasWalletFloat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements Wallet, WalletFloat
{
    use HasFactory, HasRoles, Notifiable;
    use HasWalletFloat;

    protected $hidden = ['password', 'remember_token'];

    protected $table = 'users';
    protected $guarded = false;


    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id', 'id');
    }

}
