<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'userable_id',
        'userable_type'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function userable()
    {
        return $this->morphTo();
    }

    public function isLibrarian()
    {
        return $this->role === 'librarian';
    }

    public function isMember()
    {
        return $this->role === 'member';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // If user is a member, get member details
    public function member()
    {
        if ($this->isMember()) {
            return $this->belongsTo(Member::class, 'userable_id');
        }
        return null;
    }

    // If user is a librarian, get librarian details
    public function librarian()
    {
        if ($this->isLibrarian()) {
            return $this->belongsTo(Librarian::class, 'userable_id');
        }
        return null;
    }
}