<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_code',
        'isbn',
        'title',
        'author',
        'publisher',
        'publication_year',
        'status',
        'added_date'
    ];

    protected $casts = [
        'added_date' => 'date',
        'publication_year' => 'integer'
    ];

    public function borrowRecords()
    {
        return $this->hasMany(BorrowRecord::class);
    }

    public function checkAvailability()
    {
        return $this->status === 'AVAILABLE';
    }

    public function updateStatus($newStatus)
    {
        $this->status = $newStatus;
        $this->save();
    }
}