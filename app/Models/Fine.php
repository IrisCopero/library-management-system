<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'record_id',
        'amount',
        'reason',
        'issued_date',
        'paid_date',
        'is_paid'
    ];

    protected $casts = [
        'issued_date' => 'date',
        'paid_date' => 'date',
        'is_paid' => 'boolean'
    ];

    public function borrowRecord()
    {
        return $this->belongsTo(BorrowRecord::class, 'record_id');
    }
}