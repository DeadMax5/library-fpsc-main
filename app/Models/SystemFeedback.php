<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemFeedback extends Model
{
    use HasFactory;

    protected $table = 'system_feedbacks';

    protected $fillable = ['user_id', 'rating', 'feedback'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
