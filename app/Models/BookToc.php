<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookToc extends Model
{
    use HasFactory;

    protected $table = 'book_toc';

    protected $fillable = [
        'book_id',
        'parent_id',
        'title',
        'page_number',
        'level',
        'sort_order',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function parent()
    {
        return $this->belongsTo(BookToc::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(BookToc::class, 'parent_id')->orderBy('sort_order');
    }
}
