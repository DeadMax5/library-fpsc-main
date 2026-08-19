<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Services\BookManagementService;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request as RequestFacade;
use Illuminate\Support\Facades\Storage;


class AdminBookController extends Controller
{
    protected $bookService;
    protected $workflowService;

    public function __construct(BookManagementService $bookService, WorkflowService $workflowService)
    {
        $this->bookService = $bookService;
        $this->workflowService = $workflowService;
    }

    public function index(Request $request)
    {
        $query = Book::with(['category', 'categories', 'creator']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }

        if ($request->filled('language')) {
            $query->where('language', $request->language);
        }

        if ($request->filled('publish_status')) {
            $query->where('publish_status', $request->publish_status);
        }

        if ($request->filled('year')) {
            $query->where('publish_year', $request->year);
        }

        if ($request->filled('material_type')) {
            $query->where('material_type', $request->material_type);
        }

        $books = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();
        $years = Book::select('publish_year')->distinct()->whereNotNull('publish_year')->orderBy('publish_year', 'desc')->pluck('publish_year');
        $materialTypes = Book::select('material_type')->distinct()->whereNotNull('material_type')->orderBy('material_type')->pluck('material_type');
        $bookStats = [
            'total' => Book::count(),
            'published' => Book::where('publish_status', 'PUBLISHED')->count(),
            'in_review' => Book::where('publish_status', 'IN_REVIEW')->count(),
            'drafts' => Book::where('publish_status', 'DRAFT')->count(),
        ];

        return view('admin.books.index', compact('books', 'categories', 'years', 'materialTypes', 'bookStats'));
    }

    public function show(Book $book)
    {
        $book->load(['categories', 'creator', 'workflowTransitions' => function ($q) {
            $q->orderBy('created_at', 'desc');
        }]);
        return view('admin.books.show', compact('book'));
    }

    public function viewFile(Book $book)
    {
        $path = $book->pdf_storage_path;

        if (!$path) {
            abort(404, 'No file associated with this book.');
        }

        $disk = config('filesystems.disks.s3.bucket')
            ? Storage::disk('s3')
            : Storage::disk();

        if (!$disk->exists($path)) {
            abort(404, 'File not found on server.');
        }

        $filename = $book->title . '.pdf';

        return response()->stream(function () use ($disk, $path) {
            $stream = $disk->readStream($path);
            fpassthru($stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . rawurlencode($filename) . '"',
            'Cache-Control' => 'private, no-store',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'secondary_titles.*' => 'nullable|string',
            'isbn' => 'nullable|string|max:20',
            'author' => 'required',
            'other_authors.*' => 'nullable|string',
            'other_contributors.*' => 'nullable|string',
            'material_type' => 'nullable|string',
            'deposit_number' => 'nullable|string',
            'publish_year' => 'nullable|integer|min:1800|max:' . (date('Y') + 1),
            'pdf_file' => 'required|file|mimes:pdf|max:51200', // 50MB Max
            'cover_file' => 'nullable|image',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'total_pages' => 'required|integer|min:1',
            'language' => 'required|in:ar,en,ku',
        ]);

        $book = $this->bookService->createBook(
            $request->all(),
            $request->file('pdf_file'),
            $request->file('cover_file'),
            Auth::id() ?? 1
        );

        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->full_name ?? Auth::user()->username,
            'action' => 'CREATE_BOOK',
            'book_id' => $book->id,
            'metadata_json' => [
                'title' => $book->title,
                'new' => $book->toArray()
            ]
        ]);

        return redirect()->route('admin.books.index')->with('success', __('messages.book_created_success'));
    }

    // Workflow Actions
    public function submit(Book $book)
    {
        try {
            $this->workflowService->submitForReview($book, Auth::user());
            return back()->with('success', __('messages.audit_cmt_Submitted_for_review'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function publish(Book $book)
    {
        try {
            $this->workflowService->approveAndPublish($book, Auth::user());
            return back()->with('success', __('messages.audit_cmt_Approved_and_Published'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function unpublish(Book $book)
    {
        try {
            $isPublished = $book->publish_status === 'PUBLISHED';
            $this->workflowService->returnToDraft($book, Auth::user(), "Unpublished/Cancelled by admin");

            $message = $isPublished ? __('messages.unpublish') : __('messages.cancel_review');
            return back()->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {

        $request->validate([
            'title' => 'required',
            'secondary_titles.*' => 'nullable|string',
            'isbn' => 'nullable|string|max:20',
            'author' => 'required',
            'other_authors.*' => 'nullable|string',
            'other_contributors.*' => 'nullable|string',
            'material_type' => 'nullable|string',
            'deposit_number' => 'nullable|string',
            'publish_year' => 'nullable|integer|min:1800|max:' . (date('Y') + 1),
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'total_pages' => 'required|integer|min:1',
            'language' => 'required|in:ar,en,ku',
            // Files are optional on update
            'cover_file' => 'nullable|image',
        ]);

        // Prepare data with explicit boolean handling for checkbox
        $data = $request->except(['pdf_file', 'cover_file']);
        $data['allow_full_download'] = $request->has('allow_full_download');
        
        $data['secondary_titles'] = !empty($data['secondary_titles']) ? array_values(array_filter($data['secondary_titles'])) : null;
        $data['other_authors'] = !empty($data['other_authors']) ? array_values(array_filter($data['other_authors'])) : null;
        $data['other_contributors'] = !empty($data['other_contributors']) ? array_values(array_filter($data['other_contributors'])) : null;

        $oldData = $book->toArray();

        // Update metadata
        $this->bookService->updateBook($book, $data);

        // Handle Cover Update
        if ($request->hasFile('cover_file')) {
            $path = $request->file('cover_file')->store('covers', 'public');
            if ($path) {
                $book->update(['cover_storage_path' => $path]);
            } else {
                return back()->with('error', 'Failed to upload cover image to local storage.');
            }
        }

        // Handle PDF Update
        if ($request->hasFile('pdf_file')) {
            $pdfPath = $request->file('pdf_file')->store('private_books');
            if ($pdfPath) {
                $book->update([
                    'pdf_storage_path' => $pdfPath,
                    'file_hash_sha256' => hash_file('sha256', $request->file('pdf_file')->getRealPath()),
                    'file_size_bytes' => $request->file('pdf_file')->getSize(),
                ]);
            } else {
                return back()->with('error', 'Failed to upload PDF file to local storage.');
            }
        }

        // Calculate Changes
        $changes = $book->getChanges();
        $oldValues = [];
        $newValues = [];

        foreach ($changes as $key => $value) {
            $oldValues[$key] = $oldData[$key] ?? null;
            $newValues[$key] = $value;
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->full_name ?? Auth::user()->username,
            'action' => 'UPDATE_BOOK',
            'book_id' => $book->id,
            'metadata_json' => [
                'title' => $book->title,
                'old' => $oldValues,
                'new' => $newValues
            ]
        ]);

        return redirect()->route('admin.books.index')->with('success', __('messages.book_updated_success'));
    }

    public function destroy(Book $book)
    {
        // 1. Prevent deleting Published or In Review books
        if (in_array($book->publish_status, ['PUBLISHED', 'IN_REVIEW'])) {
            return back()->with('error', 'Cannot delete a book that is Published or In Review.');
        }

        // Delete files
        /* Storage::delete($book->pdf_storage_path); */
        if ($book->cover_storage_path) {
            // Storage::disk('public')->delete($book->cover_storage_path);
        }


        // Log before delete
        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->full_name ?? Auth::user()->username,
            'action' => 'DELETE_BOOK',
            'book_id' => $book->id, // Will become NULL due to SET NULL, so we depend on metadata
            'metadata_json' => [
                'title' => $book->title,
                'isbn' => $book->isbn,
                'old' => $book->toArray()
            ]
        ]);

        $book->delete();
        return redirect()->route('admin.books.index')->with('success', __('messages.book_deleted_success'));
    }

    public function diagnostics()
    {
        $books = Book::all();
        $auditLogs = AuditLog::where('user_name', '0')->get();
        $problematicBooks = Book::where('title', '0')->orWhere('author', '0')->get();

        $storageReport = [];
        $s3Error = null;

        foreach ($books->take(50) as $book) {
            $coverExists = 'N/A';
            $pdfExists = 'N/A';

            try {
                if ($book->cover_storage_path) {
                    $coverExists = \Illuminate\Support\Facades\Storage::disk('s3')->exists($book->cover_storage_path);
                }
                if ($book->pdf_storage_path) {
                    $pdfExists = \Illuminate\Support\Facades\Storage::disk('s3')->exists($book->pdf_storage_path);
                }
            } catch (\Exception $e) {
                // Try to get more detailed error if it's an AWS exception
                $s3Error = $e->getMessage();
                if (method_exists($e, 'getPrevious') && $e->getPrevious()) {
                    $inner = $e->getPrevious();
                    $s3Error .= " | Detailed: " . $inner->getMessage();
                }
                $coverExists = 'Error';
                $pdfExists = 'Error';
            }

            $storageReport[] = [
                'id' => $book->id,
                'title' => $book->title,
                'cover_exists' => $coverExists,
                'pdf_exists' => $pdfExists,
                // Use temporaryUrl because bucket ACLs are disabled (Private Bucket)
                'cover_url' => $book->cover_storage_path ? \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($book->cover_storage_path, now()->addMinutes(60)) : '#',
            ];
        }

        $configSnapshot = [
            'AWS_DEFAULT_REGION' => config('filesystems.disks.s3.region') ?: 'MISSING',
            'AWS_BUCKET' => config('filesystems.disks.s3.bucket') ?: 'MISSING',
            'AWS_ACCESS_KEY_ID' => config('filesystems.disks.s3.key') ? substr(config('filesystems.disks.s3.key'), 0, 5) . '***' : 'MISSING',
            'AWS_ENDPOINT' => config('filesystems.disks.s3.endpoint') ?: 'Default',
            'AWS_ENDPOINT' => config('filesystems.disks.s3.endpoint') ?: 'Default',
            'S3_URL' => config('filesystems.disks.s3.url') ?: 'Default',
            'PHP Upload Limit' => ini_get('upload_max_filesize'),
            'PHP Post Max Size' => ini_get('post_max_size'),
        ];

        return view('admin.diagnostics', compact('storageReport', 'auditLogs', 'problematicBooks', 's3Error', 'configSnapshot'));
    }

    public function fixPermissions()
    {
        $books = Book::whereNotNull('cover_storage_path')->get();
        $count = 0;
        foreach ($books as $book) {
            try {
                if (\Illuminate\Support\Facades\Storage::disk('s3')->exists($book->cover_storage_path)) {
                    // Method 1: Try setVisibility
                    \Illuminate\Support\Facades\Storage::disk('s3')->setVisibility($book->cover_storage_path, 'public');

                    // Method 2 (More Aggressive): Copy content to itself to force ACL update
                    /* 
                    $content = \Illuminate\Support\Facades\Storage::disk('s3')->get($book->cover_storage_path);
                    \Illuminate\Support\Facades\Storage::disk('s3')->put($book->cover_storage_path, $content, 'public');
                    */

                    $count++;
                }
            } catch (\Exception $e) {
                // Continue
            }
        }
        return back()->with('success', "Attempted to fix permissions for {$count} books. If images still fail, check Bucket Block Public Access settings on AWS Console.");
    }
}
