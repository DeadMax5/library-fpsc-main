<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookPreviewSession;
use App\Models\BookPreviewPage;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class PreviewEngineService
{
    protected const PREVIEW_PERCENTAGE = 0.05;
    protected const SESSION_DURATION_MINUTES = 120; // 2 hours

    /**
     * Start a new preview session for a user + book.
     * Uses existing session if valid one exists.
     */
    public function startSession(Book $book, ?User $user, ?string $ipAddress = null, ?string $userAgent = null): BookPreviewSession
    {
        // 1. Check for existing active session for this user/ip
        $query = BookPreviewSession::where('book_id', $book->id)
            ->where('expires_at', '>', now());

        if ($user) {
            $query->where('user_id', $user->id);
        } else {
            // For guests, we might use IP or SessionID. 
            // Better to use a cookie-based token passed in, but for now we'll create new.
            // Ideally we prevent guests from spamming by checking IP recently.
             if ($ipAddress) {
                 $query->where('ip_address', $ipAddress);
             }
        }

        $existing = $query->latest('generated_at')->first();
        if ($existing) {
            return $existing;
        }

        // 2. Calculate Pages
        $totalPages = $book->total_pages;
        $allowedCount = ceil($totalPages * self::PREVIEW_PERCENTAGE);
        
        // Min/Max limits
        $allowedCount = max(3, $allowedCount); // Minimum 3 pages
        $allowedCount = min(25, $allowedCount); // Maximum 25 pages

        // 3. Select Random Pages
        // Exclude cover (1) or others if needed. Assuming 1-indexed.
        $availablePages = range(1, $totalPages);
        shuffle($availablePages);
        $selectedPages = array_slice($availablePages, 0, $allowedCount);
        sort($selectedPages);

        // 4. Create Session
        $session = BookPreviewSession::create([
            'book_id' => $book->id,
            'user_id' => $user ? $user->id : null,
            'session_token' => Str::upper(Str::random(32)),
            'preview_percent' => self::PREVIEW_PERCENTAGE * 100,
            'preview_pages_count' => $allowedCount,
            'preview_pages_json' => $selectedPages,
            'generated_at' => now(),
            'expires_at' => now()->addMinutes(self::SESSION_DURATION_MINUTES),
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        // 5. Populate Pages Table (optional, for easier SQL joins)
        foreach ($selectedPages as $pNum) {
            BookPreviewPage::create([
                'preview_session_id' => $session->id,
                'page_number' => $pNum,
            ]);
        }

        return $session;
    }

    /**
     * Generate secure Signed URLs for the selected pages.
     */
    public function getSignedUrls(BookPreviewSession $session): array
    {
        $urls = [];
        $pages = $session->preview_pages_json ?? [];

        foreach ($pages as $pageNumber) {
            // Route should be defined as: route('book.preview.page', ['token' => ..., 'page' => ...])
            // We use specialized signed URLs that expire with the session
            $uls = URL::temporarySignedRoute(
                'book.page.view',
                $session->expires_at,
                [
                    'token' => $session->session_token,
                    'page' => $pageNumber
                ]
            );
            
            $urls[$pageNumber] = $uls;
        }

        return $urls;
    }

    /**
     * Verify access for a specific request.
     */
    public function validatePageAccess(string $token, int $pageNumber): ?BookPreviewSession
    {
        $session = BookPreviewSession::where('session_token', $token)
            ->where('expires_at', '>', now())
            ->first();

        if (!$session) {
            return null;
        }

        // Check if page is in the allowed list
        $allowed = collect($session->preview_pages_json)->contains($pageNumber);
        
        if (!$allowed) {
            return null;
        }

        return $session;
    }
}
