<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
    'full_name',
    'username',
    'email',
    'password',
];

public function getNameAttribute(): string
{
    return $this->full_name ?? $this->username ?? 'User';
}
}