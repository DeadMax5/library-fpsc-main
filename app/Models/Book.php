<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HashIdObfuscation;

class Book extends Model
{
    use HasFactory, HashIdObfuscation;

    protected $fillable = [
        'isbn',
        'deposit_number',
        'title',
        'secondary_titles',
        'subtitle',
        'author',
        'other_authors',
        'other_contributors',
        'publisher',
        'publish_year',
        'language',
        'category_id',
        'material_type',
        'description',
        'keywords',
        'rights_owner',
        'license_type',
        'license_notes',
        'pdf_storage_path',
        'cover_storage_path',
        'file_hash_sha256',
        'total_pages',
        'file_size_bytes',
        'is_active',
        'publish_status',
        'created_by',
        'published_at',
        'allow_full_download',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_active' => 'boolean',
        'allow_full_download' => 'boolean',
        'secondary_titles' => 'array',
        'other_authors' => 'array',
        'other_contributors' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_category');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'book_favorites', 'book_id', 'user_id')->withTimestamps();
    }

    public function toc()
    {
        return $this->hasMany(BookToc::class)->orderBy('sort_order');
    }

    public function previewSessions()
    {
        return $this->hasMany(BookPreviewSession::class);
    }

    public function workflowTransitions()
    {
        return $this->hasMany(WorkflowTransition::class)->orderBy('created_at', 'desc');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function ratings()
    {
        return $this->hasMany(BookRating::class);
    }

    public function averageRating()
    {
        return $this->ratings()->avg('rating') ?: 0;
    }

    /**
     * Get the cover URL handling S3 or local storage
     * Falls back to placeholder if file doesn't exist
     */
    public function getCoverUrlHandledAttribute()
    {
        if (!$this->cover_storage_path) {
            return asset('images/book-placeholder.svg');
        }

        try {
            if (config('filesystems.disks.s3.bucket')) {
                return \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl(
                    $this->cover_storage_path,
                    now()->addMinutes(60)
                );
            } else {
                // Check if file exists locally
                $fullPath = storage_path('app/public/' . $this->cover_storage_path);
                if (file_exists($fullPath)) {
                    return asset('storage/' . $this->cover_storage_path);
                } else {
                    // Return placeholder if file doesn't exist
                    return asset('images/book-placeholder.svg');
                }
            }
        } catch (\Exception $e) {
            return asset('images/book-placeholder.svg');
        }
    }
}
