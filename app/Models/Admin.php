<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admin';
    protected $fillable = ['username', 'password', 'nama'];
    protected $hidden = ['password'];
    protected $casts = ['password' => 'hashed'];

    // Nonaktifkan updated_at karena tabel tidak punya kolom tersebut
    const UPDATED_AT = null;
}