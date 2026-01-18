<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowRecord extends Model  // Make sure class name is BorrowRecord, not BorrowRecod
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'member_id',
        'borrow_date',
        'due_date',
        'return_date',
        'is_returned',
        'transaction_type',
        'fine_amount',
        'fine_paid'
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'is_returned' => 'boolean',
        'fine_paid' => 'boolean'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class, 'record_id');
    }
}