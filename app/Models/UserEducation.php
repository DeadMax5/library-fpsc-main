<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserEducation extends Model
{
    use HasFactory;

    protected $table = 'user_educations'; // Explicit table name

    protected $fillable = [
        'user_id',
        'degree_level',
        'university',
        'college',
        'department',
        'country',
        'attachment_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
