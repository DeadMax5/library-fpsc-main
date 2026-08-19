<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookManagementService
{
    /**
     * Create a new book record and store files.
     */
    public function createBook(array $data, UploadedFile $pdfFile, ?UploadedFile $coverFile, int $userId): Book
    {
        // 1. Store PDF (Private)
        $pdfPath = $pdfFile->store('private_books');
        if (!$pdfPath) {
            throw new \Exception("Failed to upload PDF to local storage.");
        }

        // 2. Store Cover (Public)
        $coverPath = null;
        if ($coverFile) {
            $coverPath = $coverFile->store('covers', 'public');
            if (!$coverPath) {
                throw new \Exception("Failed to upload cover to local storage.");
            }
        }

        // 3. Page Count
        $totalPages = $data['total_pages'] ?? 0;

        // 4. Create Record
        // Explicitly defining specific array to ensure clean keys
        $attributes = [
            'title' => $data['title'],
            'secondary_titles' => !empty($data['secondary_titles']) ? array_values(array_filter($data['secondary_titles'])) : null,
            'author' => $data['author'],
            'other_authors' => !empty($data['other_authors']) ? array_values(array_filter($data['other_authors'])) : null,
            'other_contributors' => !empty($data['other_contributors']) ? array_values(array_filter($data['other_contributors'])) : null,
            'category_id' => $data['categories'][0] ?? null,
            'material_type' => $data['material_type'] ?? null,
            'deposit_number' => $data['deposit_number'] ?? null,
            'publish_year' => $data['publish_year'] ?? null,
            'description' => $data['description'] ?? null,
            'language' => $data['language'] ?? 'ar',
            'rights_owner' => $data['rights_owner'] ?? null,
            'license_type' => $data['license_type'] ?? null,
            'allow_full_download' => isset($data['allow_full_download']) ? (bool) $data['allow_full_download'] : false,

            // Files
            'pdf_storage_path' => $pdfPath,
            'cover_storage_path' => $coverPath,
            'file_hash_sha256' => hash_file('sha256', $pdfFile->getRealPath()),
            'file_size_bytes' => $pdfFile->getSize(),
            'total_pages' => $totalPages,

            // Status
            'publish_status' => 'DRAFT',
            'created_by' => $userId,
        ];

        // Logging to debug if needed (can remove later)
        // \Illuminate\Support\Facades\Log::info('Creating Book', $attributes);

        $book = Book::create($attributes);

        if (isset($data['categories']) && is_array($data['categories'])) {
            $book->categories()->sync($data['categories']);
        }

        return $book;
    }

    /**
     * Update book metadata.
     */
    public function updateBook(Book $book, array $data): bool
    {
        if (isset($data['categories']) && is_array($data['categories'])) {
            $book->categories()->sync($data['categories']);
            $data['category_id'] = $data['categories'][0] ?? null;
        }

        return $book->update($data);
    }
}
