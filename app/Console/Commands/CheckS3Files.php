<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;

class CheckS3Files extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 's3:check {book_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check if a book\'s files exist on S3';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $bookId = $this->argument('book_id');
        $book = Book::find($bookId);

        if (!$book) {
            $this->error("Book not found!");
            return;
        }

        $this->info("Checking files for Book: {$book->title}");

        // Check Cover
        if ($book->cover_storage_path) {
            $exists = Storage::disk('s3')->exists($book->cover_storage_path);
            if ($exists) {
                $this->info("✅ Cover exists on S3: {$book->cover_storage_path}");
                $this->line("URL: " . Storage::disk('s3')->url($book->cover_storage_path));
            } else {
                $this->error("❌ Cover NOT found on S3: {$book->cover_storage_path}");
            }
        } else {
            $this->warn("⚠️ No cover storage path set for this book.");
        }

        // Check PDF
        if ($book->pdf_storage_path) {
            $exists = Storage::disk('s3')->exists($book->pdf_storage_path);
            if ($exists) {
                $this->info("✅ PDF exists on S3: {$book->pdf_storage_path}");
            } else {
                $this->error("❌ PDF NOT found on S3: {$book->pdf_storage_path}");
            }
        } else {
            $this->warn("⚠️ No PDF storage path set for this book.");
        }
    }
}
