<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookPreviewPage extends Model
{
    use HasFactory;

    public $timestamps = false; // Just a mapping

    protected $fillable = [
        'preview_session_id',
        'page_number',
    ];

    public function session()
    {
        return $this->belongsTo(BookPreviewSession::class, 'preview_session_id');
    }
}
