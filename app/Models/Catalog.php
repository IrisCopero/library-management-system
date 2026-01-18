<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalog extends Model
{
    use HasFactory;

    protected $fillable = [
        'catalog_code',
        'name',
        'description',
        'last_updated'
    ];

    protected $casts = [
        'last_updated' => 'date'
    ];
}