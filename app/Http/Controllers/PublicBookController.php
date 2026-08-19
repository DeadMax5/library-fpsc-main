<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\PreviewEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicBookController extends Controller
{
    protected $previewEngine;

    public function __construct(PreviewEngineService $previewEngine)
    {
        $this->previewEngine = $previewEngine;
    }

    public function index(Request $request)
    {
        // 1. Fetch Filter Data (Distinct values for filters)
        $categories = \App\Models\Category::withCount(['books' => function ($q) {
            $q->where('publish_status', 'PUBLISHED');
        }])->get();
        
        $years = Book::where('publish_status', 'PUBLISHED')->select('publish_year')->distinct()->orderBy('publish_year', 'desc')->pluck('publish_year');
        $institutions = Book::where('publish_status', 'PUBLISHED')->whereNotNull('publisher')->select('publisher')->distinct()->orderBy('publisher')->pluck('publisher');

        // 2. Base Query
        $query = Book::with('categories')->where('publish_status', 'PUBLISHED');

        // 3. Apply Filters
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('author', 'like', '%' . $request->search . '%')
                    ->orWhere('isbn', 'like', '%' . $request->search . '%')
                    ->orWhere('keywords', 'like', '%' . $request->search . '%')
                    ->orWhere('secondary_titles', 'like', '%' . $request->search . '%')
                    ->orWhere('other_authors', 'like', '%' . $request->search . '%')
                    ->orWhere('other_contributors', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        if ($request->filled('institution')) {
             $query->where('publisher', $request->institution);
        }

        if ($request->filled('year')) {
            $query->where('publish_year', $request->year);
        }

        if ($request->filled('keyword')) {
            $query->where('keywords', 'like', '%' . $request->keyword . '%');
        }
        
         // My Favorites Filter
        if ($request->filled('favorites') && Auth::check()) {
            $query->whereHas('favoritedBy', function($q) {
                $q->where('user_id', Auth::id());
            });
        }

        // 4. Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('publish_year', 'asc')->orderBy('created_at', 'asc');
                break;
            case 'az':
                $query->orderBy('title', 'asc');
                break;
            case 'za':
                $query->orderBy('title', 'desc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc'); // Changed to created_at for "recently added" feel, or use publish_year
                break;
        }

        $books = $query->paginate(12)->withQueryString();
        
        // Recently Added (Top 5)
        $recentBooks = Book::where('publish_status', 'PUBLISHED')->orderBy('created_at', 'desc')->take(5)->get();

        $favoritedBookIds = Auth::check() ? Auth::user()->favorites()->pluck('books.id')->toArray() : [];

        return view('public.catalog.index', compact('books', 'categories', 'years', 'institutions', 'recentBooks', 'favoritedBookIds'));
    }

    public function toggleFavorite($id)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => __('auth.login_required')], 401);
        }

        $book = Book::findByHashOrFail($id);
        $user = Auth::user();

        $user->favorites()->toggle($book->id);

        $isFavorited = $user->favorites()->where('book_id', $book->id)->exists();

        return response()->json([
            'status' => 'success',
            'is_favorited' => $isFavorited,
            'message' => $isFavorited ? __('messages.added_to_favorites') : __('messages.removed_from_favorites')
        ]);
    }

    public function show($id)
    {
        // Decode Hash ID
        $book = Book::findByHashOrFail($id);

        if ($book->publish_status !== 'PUBLISHED') {
            abort(404);
        }

        $book->increment('view_count');

        $book->load('toc');
        return view('public.catalog.show', compact('book'));
    }

    public function startPreview(Request $request, $id)
    {
        $book = Book::findByHashOrFail($id);

        if ($book->publish_status !== 'PUBLISHED') {
            abort(404);
        }

        // Logic: Guest or Auth?
        // We allow both, but track them differently if implemented.
        $user = Auth::user();

        $session = $this->previewEngine->startSession($book, $user, $request->ip(), $request->userAgent());
        $signedUrls = $this->previewEngine->getSignedUrls($session);

        return view('public.catalog.preview', compact('book', 'session', 'signedUrls'));
    }

    public function download($id)
    {
        $user = Auth::user();

        $book = Book::findByHashOrFail($id);

        // Access Logic:
        // 1. Admins/Librarians always allowed.
        // 2. If 'allow_full_download' is true, Students/Users allowed.
        // 3. If user has APPROVED 'DOWNLOAD' request, allowed.

        $isStaff = $user->hasRole('Super Admin') || $user->hasRole('Library Admin');
        $isAllowedPublic = $book->allow_full_download;

        $hasApprovedRequest = false;
        if (!$isStaff && !$isAllowedPublic) {
            $hasApprovedRequest = \App\Models\BookRequest::where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->where('type', 'DOWNLOAD')
                ->where('status', 'APPROVED')
                ->exists();
        }

        if (!$isStaff && !$isAllowedPublic && !$hasApprovedRequest) {
            abort(403, 'Access denied. You do not have permission to download this file.');
        }

        // Correct column name is pdf_storage_path
        if (!\Illuminate\Support\Facades\Storage::disk('s3')->exists($book->pdf_storage_path)) {
            abort(404, 'File not found on server.');
        }

        return \Illuminate\Support\Facades\Storage::disk('s3')->download($book->pdf_storage_path, $book->title . '.pdf');
    }

    public function rateBook(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => 'يجب تسجيل الدخول'], 401);
        }

        $book = Book::findByHashOrFail($id);

        \App\Models\BookRating::updateOrCreate(
            ['user_id' => Auth::id(), 'book_id' => $book->id],
            ['rating' => $request->rating, 'review' => $request->review]
        );

        return response()->json([
            'status' => 'success',
            'message' => 'تم حفظ تقييمك للكتاب بنجاح!',
            'average' => round($book->averageRating(), 1)
        ]);
    }

    public function submitFeedback(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1500',
        ]);

        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => 'يجب تسجيل الدخول'], 401);
        }

        \App\Models\SystemFeedback::create([
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'feedback' => $request->feedback
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'شكراً لمشاركتنا رأيك في المنصة! تم حفظ تقييمك بنجاح.'
        ]);
    }
}
