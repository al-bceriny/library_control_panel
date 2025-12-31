<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{

    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'category',
        'price',
        'status',
        'published_at',
    ];

    // Relationships
    public function borrowRequests()
    {
        return $this->hasMany(BorrowRequest::class);
    }



    
}
