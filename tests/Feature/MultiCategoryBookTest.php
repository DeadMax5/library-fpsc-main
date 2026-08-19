<?php

use App\Models\Book;
use App\Models\Category;
use App\Models\User;

it('associates a book with multiple categories', function () {
    $user = User::factory()->create();
    $science = Category::create(['name' => 'Science', 'is_active' => true]);
    $history = Category::create(['name' => 'History', 'is_active' => true]);

    $book = Book::create([
        'title' => 'Multi Category Book',
        'author' => 'Test Author',
        'category_id' => $science->id,
        'language' => 'ar',
        'pdf_storage_path' => 'private_books/test.pdf',
        'created_by' => $user->id,
        'publish_status' => 'DRAFT',
        'total_pages' => 50,
    ]);

    $book->categories()->sync([$science->id, $history->id]);

    expect($book->categories()->pluck('categories.id')->sort()->values()->all())
        ->toBe([$science->id, $history->id]);

    expect($science->books()->pluck('books.id')->contains($book->id))->toBeTrue()
        ->and($history->books()->pluck('books.id')->contains($book->id))->toBeTrue();
});
