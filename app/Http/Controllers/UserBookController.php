<?php

namespace App\Http\Controllers;

use App\Services\BookManagementService;
use App\Services\WorkflowService;
use App\Models\Category;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBookController extends Controller
{
    protected $bookService;
    protected $workflowService;

    public function __construct(BookManagementService $bookService, WorkflowService $workflowService)
    {
        $this->bookService = $bookService;
        $this->workflowService = $workflowService;
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.upload', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'author' => 'required|string|max:255',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'pdf_file' => 'required|file|mimes:pdf|max:51200', // 50MB Max
            'cover_file' => 'nullable|image|max:5120', // 5MB Max
            'description' => 'nullable|string',
            'language' => 'required|in:ar,en,ku',
            'total_pages' => 'nullable|integer|min:0',
            'rights_owner' => 'nullable|string|max:255',
            'keywords' => 'nullable|string|max:500',
            'allow_full_download' => 'nullable|in:1,0,on',
        ]);

        try {
            // 1. Create Book (Draft)
            $book = $this->bookService->createBook(
                $request->all(),
                $request->file('pdf_file'),
                $request->file('cover_file'),
                Auth::id()
            );

            // 2. Auto-Submit for Review
            $this->workflowService->submitForReview($book, Auth::user());

            // 3. Log Action
            AuditLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->full_name ?? Auth::user()->username,
                'action' => 'USER_UPLOAD_BOOK',
                'book_id' => $book->id,
                'metadata_json' => [
                    'title' => $book->title,
                    'status' => 'IN_REVIEW'
                ]
            ]);

            return redirect()->route('books.my_books')->with('success', __('messages.book_submitted_success') ?? 'تم رفع الكتاب بنجاح وإرساله للمراجعة.');

        } catch (\Exception $e) {
            return back()->with('error', 'Upload failed: ' . $e->getMessage())->withInput();
        }
    }

    public function index()
    {
        $books = \App\Models\Book::where('created_by', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('books.my_books', compact('books'));
    }

    public function edit($id)
    {
        $book = \App\Models\Book::where('created_by', Auth::id())->findOrFail($id);
        
        if ($book->publish_status === 'PUBLISHED') {
            return back()->with('error', __('messages.cannot_edit_published_book') ?? 'لا يمكن تعديل الكتاب بعد نشره.');
        }

        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $book = \App\Models\Book::where('created_by', Auth::id())->findOrFail($id);

        if ($book->publish_status === 'PUBLISHED') {
            return back()->with('error', __('messages.cannot_edit_published_book') ?? 'لا يمكن تعديل الكتاب بعد نشره.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'author' => 'required|string|max:255',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'pdf_file' => 'nullable|file|mimes:pdf|max:51200', // Optional on Update
            'cover_file' => 'nullable|image|max:5120', // Optional on Update
            'description' => 'nullable|string',
            'language' => 'required|in:ar,en,ku',
            'total_pages' => 'nullable|integer|min:0',
            'rights_owner' => 'nullable|string|max:255',
            'keywords' => 'nullable|string|max:500',
            'allow_full_download' => 'nullable|in:1,0,on',
        ]);

        try {
            // Update fields manually for now as BookService update might be complex or missing
            $book->title = $request->title;
            $book->isbn = $request->isbn;
            $book->author = $request->author;
            $book->category_id = $request->categories[0] ?? null;
            $book->description = $request->description;
            $book->language = $request->language;
            $book->total_pages = $request->total_pages;
            $book->rights_owner = $request->rights_owner;
            $book->keywords = $request->keywords;
            $book->allow_full_download = $request->has('allow_full_download');

            // Handle PDF
            if ($request->hasFile('pdf_file')) {
                $path = $request->file('pdf_file')->store('private_books'); 
                $book->pdf_storage_path = $path;
                $book->file_size_bytes = $request->file('pdf_file')->getSize();
            }

            // Handle Cover
            if ($request->hasFile('cover_file')) {
                $path = $request->file('cover_file')->store('covers', 'public');
                $book->cover_storage_path = $path;
            }

            $book->save();

            if ($request->has('categories')) {
                $book->categories()->sync($request->categories);
            }

            // Re-submit for review if it was rejected
            if ($book->publish_status === 'REJECTED') {
                 $this->workflowService->submitForReview($book, Auth::user());
            } else {
                 // Audit Log
                 AuditLog::create([
                    'user_id' => Auth::id(),
                    'user_name' => Auth::user()->full_name ?? Auth::user()->username,
                    'action' => 'USER_UPDATE_BOOK',
                    'book_id' => $book->id,
                    'metadata_json' => ['changes' => $book->getChanges()]
                 ]);
            }

            return redirect()->route('books.my_books')->with('success', __('messages.book_updated_success') ?? 'تم تحديث الكتاب بنجاح.');

        } catch (\Exception $e) {
            return back()->with('error', 'Update failed: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        $book = \App\Models\Book::where('created_by', Auth::id())->findOrFail($id);

        if ($book->publish_status === 'PUBLISHED') {
            return back()->with('error', __('messages.cannot_delete_published_book') ?? 'لا يمكن حذف الكتاب المنشور.');
        }

        $book->delete();
        return back()->with('success', __('messages.book_deleted_success') ?? 'تم حذف الكتاب بنجاح.');
    }
}
