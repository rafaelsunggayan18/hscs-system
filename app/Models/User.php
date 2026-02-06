<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'lastname',
        'firstname',
        'middle_initial',
        'prefix',
        'address',
        'sex',
        'role',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getFullNameAttribute()
    {
        $name = "{$this->lastname}, {$this->firstname}";
        if ($this->middle_initial) {
            $name .= " {$this->middle_initial}.";
        }
        if ($this->prefix) {
            $name .= " {$this->prefix}";
        }
        return $name;
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isStaff()
    {
        return $this->role === 'staff';
    }
}