<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'address',
        'phone',
        'is_active',
    ];

    // Relasi: Satu user bisa punya banyak order
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Relasi: Satu user bisa kirim banyak pesan
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}