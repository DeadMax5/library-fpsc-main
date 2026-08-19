<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RequestMessage extends Model
{
    use HasFactory;

    protected $fillable = ['book_request_id', 'user_id', 'message', 'is_read', 'attachment_path'];

    public function request() // Renamed from bookRequest for cleaner usage
    {
        return $this->belongsTo(BookRequest::class, 'book_request_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
