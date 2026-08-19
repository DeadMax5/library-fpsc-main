<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookRequest extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'type',
        'status',
        'admin_note',
        'user_note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function messages()
    {
        return $this->hasMany(RequestMessage::class);
    }
}
