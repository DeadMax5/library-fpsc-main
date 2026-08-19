<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCertificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'center_name',
        'country',
        'attachment_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
