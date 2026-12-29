<?php

/**
 * Model pengguna untuk autentikasi Laravel. Password disembunyikan dari output dan otomatis di-hash.
 */


namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'is_admin'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed', 'is_admin' => 'boolean'];
}
