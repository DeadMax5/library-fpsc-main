<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookPreviewSession extends Model
{
    use HasFactory;

    public $timestamps = false; // We use generate_at

    protected $fillable = [
        'book_id',
        'user_id',
        'session_token',
        'preview_percent',
        'preview_pages_count',
        'preview_pages_json',
        'generated_at',
        'expires_at',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'preview_pages_json' => 'array',
        'generated_at' => 'datetime',
        'expires_at' => 'datetime',
        'preview_percent' => 'decimal:2',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pages()
    {
        return $this->hasMany(BookPreviewPage::class, 'preview_session_id');
    }
}
