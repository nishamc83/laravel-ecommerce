<?php

namespace App\Models;

// app/Models/User.php
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable {
    use Notifiable, HasRoles;

    protected $fillable = ['name','username','email','phone','password'];

    public function orders() {
        return $this->hasMany(Order::class);
    }
    public function cartItems() {
        return $this->hasMany(CartItem::class);
    }
}
