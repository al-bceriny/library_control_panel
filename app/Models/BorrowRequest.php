<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowRequest extends Model
{

    protected $fillable = [
        'status',
        'fee',
        'start_date',
        'due_date',
        'note',
        'user_id',
        'book_id',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }






}
