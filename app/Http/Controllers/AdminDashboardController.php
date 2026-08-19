<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use App\Models\BookPreviewSession;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Route regular users to their personalized home page
        if (!$user->hasRole('Super Admin') && !$user->hasRole('Library Admin')) {
            return $this->studentHome($user);
        }

        // Admin Dashboard Logic (unchanged)
        return $this->adminDashboard($user);
    }

    /**
     * Student/Regular User Home Page
     */
    private function studentHome($user)
    {
        // Recent published books
        $recentBooks = Book::where('publish_status', 'PUBLISHED')
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        // User's favorite books
        $favoriteBooks = $user->favorites()
            ->where('publish_status', 'PUBLISHED')
            ->with('category')
            ->take(6)
            ->get();

        // Most viewed books
        $popularBooks = Book::where('publish_status', 'PUBLISHED')
            ->with('category')
            ->orderBy('view_count', 'desc')
            ->take(6)
            ->get();

        // Categories with published book counts
        $categories = Category::withCount(['books' => function ($q) {
            $q->where('publish_status', 'PUBLISHED');
        }])->having('books_count', '>', 0)->get();

        // Quick stats for the user
        $stats = [
            'total_books' => Book::where('publish_status', 'PUBLISHED')->count(),
            'total_categories' => Category::count(),
            'my_favorites' => $user->favorites()->count(),
        ];

        // Has user submitted feedback in the last 5 days?
        $hasRecentFeedback = \App\Models\SystemFeedback::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(5))
            ->exists();

        return view('student.home', compact('recentBooks', 'favoriteBooks', 'popularBooks', 'categories', 'stats', 'hasRecentFeedback'));
    }

    /**
     * Admin Dashboard with full statistics
     */
    private function adminDashboard($user)
    {
        $topBooks = Book::orderBy('view_count', 'desc')
            ->take(5)
            ->get()
            ->map(function ($book) {
                $book->cover_url_handled = null;
                if ($book->cover_storage_path) {
                    try {
                        if (config('filesystems.disks.s3.bucket')) {
                            $book->cover_url_handled = \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($book->cover_storage_path, now()->addMinutes(60));
                        } else {
                            $book->cover_url_handled = asset('storage/' . $book->cover_storage_path);
                        }
                    } catch (\Exception $e) {
                        $book->cover_url_handled = null;
                    }
                }
                return $book;
            });

        $stats = [
            'total_books' => Book::count(),
            'published_books' => Book::where('publish_status', 'PUBLISHED')->count(),
            'pending_reviews' => Book::where('publish_status', 'IN_REVIEW')->count(),
            'total_users' => User::count(),
            'total_previews' => BookPreviewSession::count(),
            'active_previews' => BookPreviewSession::where('expires_at', '>', now())->count(),
            'total_book_ratings' => \App\Models\BookRating::count(),
            'avg_book_rating' => round(\App\Models\BookRating::avg('rating') ?: 0, 1),
            'total_system_feedbacks' => \App\Models\SystemFeedback::count(),
            'avg_system_rating' => round(\App\Models\SystemFeedback::avg('rating') ?: 0, 1),
        ];

        $booksPerCategory = DB::table('categories')
            ->leftJoin('book_category', 'categories.id', '=', 'book_category.category_id')
            ->leftJoin('books', 'books.id', '=', 'book_category.book_id')
            ->select('categories.name as category', DB::raw('count(distinct books.id) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get()
            ->map(function ($item) {
                return [
                    'category' => $item->category ?: 'Uncategorized',
                    'count' => (int) $item->total,
                ];
            });

        $previewsLast7Days = BookPreviewSession::select(DB::raw('DATE(generated_at) as date'), DB::raw('count(*) as count'))
            ->where('generated_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $usersByRole = DB::table('roles')
            ->leftJoin('user_roles', 'roles.id', '=', 'user_roles.role_id')
            ->select('roles.name as role', DB::raw('count(user_roles.user_id) as count'))
            ->groupBy('roles.name')
            ->get();

        $booksGrowth = Book::select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('count(*) as count'))
            ->groupBy('month')
            ->orderBy('month')
            ->limit(12)
            ->get();

        $usersByEducation = User::select('education_level', DB::raw('count(*) as count'))
            ->whereNotNull('education_level')
            ->groupBy('education_level')
            ->get();

        $usersByAge = User::select('age_group', DB::raw('count(*) as count'))
            ->whereNotNull('age_group')
            ->groupBy('age_group')
            ->get();

        $recentFeedbacks = \App\Models\SystemFeedback::with('user')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'booksPerCategory', 'previewsLast7Days', 'topBooks', 'usersByRole', 'booksGrowth', 'usersByEducation', 'usersByAge', 'recentFeedbacks'));
    }

    public function feedbacks()
    {
        $systemFeedbacks = \App\Models\SystemFeedback::with('user')->latest()->paginate(10, ['*'], 'sys_page');
        $bookRatings = \App\Models\BookRating::with(['user', 'book'])->latest()->paginate(10, ['*'], 'book_page');

        return view('admin.feedbacks.index', compact('systemFeedbacks', 'bookRatings'));
    }
}
