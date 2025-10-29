<?php

namespace App\Models;

use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements JWTSubject
{
    protected $primaryKey = 'user_id'; // <-- important

    protected $fillable = [
        'phonenumber',
        'password',
        'gender',
    ];

    protected $hidden = [
        'password',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey(); // will return user_id
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}

