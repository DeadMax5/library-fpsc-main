<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\HashIdObfuscation;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HashIdObfuscation;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'full_name',
        'username',
        'email',
        'password',
        'status',
        'is_admin',
        'education_level',
        'phone_number',
        'age_group',
        'otp_code',
        'otp_expires_at',
        // Profile Fields
        'identity_type',
        'profile_photo_path',
        'bio',
        'specialization',
        'institution_name',
        'institution_orientation',
        'position',
        'college',
        'department',
        'study_major',
        'study_stage',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function experiences()
    {
        return $this->hasMany(UserExperience::class);
    }
    
    public function favorites()
    {
        return $this->belongsToMany(Book::class, 'book_favorites', 'user_id', 'book_id')->withTimestamps();
    }

    public function educations()
    {
        return $this->hasMany(UserEducation::class);
    }

    public function certificates()
    {
        return $this->hasMany(UserCertificate::class);
    }

    public function skills()
    {
        return $this->hasMany(UserSkill::class);
    }

    public function books()
    {
        return $this->hasMany(Book::class, 'created_by');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
    
    // Helper to check role
    public function hasRole($roleName)
    {
        if ($this->is_admin) {
            return true; // Super admin flag override
        }
        return $this->roles()->where('name', $roleName)->exists();
    }

    public function getDisplayNameAttribute()
    {
        return !empty($this->full_name) ? $this->full_name : (!empty($this->name) ? $this->name : (!empty($this->username) ? $this->username : 'مستخدم مجهول'));
    }
}
