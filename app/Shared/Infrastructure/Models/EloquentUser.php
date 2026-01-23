<?php

namespace App\Shared\Infrastructure\Models;

use Illuminate\Foundation\Auth\User;
use Laravel\Sanctum\HasApiTokens;


/**
 * @property string $id
 * @property string $name
 * @property string $email
 * @property string $password
 */
class EloquentUser extends User
{
    use HasApiTokens;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];
}
