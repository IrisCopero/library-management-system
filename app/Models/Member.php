<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_code',
        'name',
        'email',
        'phone',
        'address',
        'join_date',
        'status',
        'books_allowed',
        'current_borrowed'
    ];

    protected $casts = [
        'join_date' => 'date'
    ];

    public function borrowRecords()
    {
        return $this->hasMany(BorrowRecord::class);
    }

    public function fines()
    {
        return $this->hasManyThrough(Fine::class, BorrowRecord::class);
    }

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function borrowBook($bookId)
    {
        if ($this->current_borrowed < $this->books_allowed && $this->status === 'ACTIVE') {
            return true;
        }
        return false;
    }

    public function calculateTotalFines()
    {
        return $this->fines()->where('fine_paid', false)->sum('amount');
    }
}