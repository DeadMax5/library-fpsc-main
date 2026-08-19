<?php

namespace App\Http\Controllers;

use App\Models\BookRequest;
use App\Models\User;
use App\Notifications\NewRequestNotification;
use App\Notifications\RequestStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Models\AuditLog;

class BookRequestController extends Controller
{
    /**
     * Submit a new request (Student).
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'type' => 'required|in:DOWNLOAD,PRINT',
            'user_note' => 'nullable|string|max:500',
        ]);

        // Check for pending requests for same book
        $exists = BookRequest::where('user_id', Auth::id())
            ->where('book_id', $request->book_id)
            ->where('status', 'PENDING')
            ->exists();

        if ($exists) {
            return back()->with('error', 'يوجد لديك طلب معلق لهذا الكتاب بالفعل.');
        }

        $bookRequest = BookRequest::create([
            'user_id' => Auth::id(),
            'book_id' => $request->book_id,
            'type' => $request->type,
            'user_note' => $request->user_note,
        ]);

        // Notify Admins
        // We find all users who are Super Admin or Library Admin
        // This requires iterating users or a smarter query if Spatie is used efficiently.
        // For simplicity, we filter in memory or assume a few admins.
        $admins = User::all()->filter(function ($user) {
            return $user->hasRole('Super Admin') || $user->hasRole('Library Admin');
        });

        Notification::send($admins, new NewRequestNotification($bookRequest));

        return back()->with('success', 'تم إرسال الطلب بنجاح. سيتم إشعارك عند الموافقة.');
    }

    /**
     * List all requests (Admin).
     */
    /**
     * Unified List (Notifications + Requests) for both Admin and Student.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // 1. Fetch Notifications
        $notifications = $user->notifications;
        // Mark only displayed unread notifications as read? 
        // For consistency with previous code, let's keep marking all unread as read for now, 
        // OR we could remove this side effect from the Requests index if desired. 
        // Given the code structure, this controller serves "Requests Index" which also showed notifications.
        // Let's keep it but maybe we should rely on the NotificationController for detailed notification management.
        $user->unreadNotifications->markAsRead();

        // 2. Fetch Requests based on Role
        $query = BookRequest::with(['user', 'book']);

        // --- APPY FILTERS ---

        // Search (Book Title or User Name)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('book', function($b) use ($search) {
                    $b->where('title', 'LIKE', "%$search%");
                })->orWhereHas('user', function($u) use ($search) {
                    $u->where('first_name', 'LIKE', "%$search%")
                      ->orWhere('last_name', 'LIKE', "%$search%")
                      ->orWhere('username', 'LIKE', "%$search%");
                });
            });
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by Date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // --- END FILTERS ---

        if ($user->hasRole('Super Admin') || $user->hasRole('Library Admin')) {
            // Admin sees all
            $requests = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        } else {
            // Student sees only their own
            $requests = $query->where('user_id', $user->id)->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        }
            
        return view('requests.index', compact('requests', 'notifications'));
    }

    /**
     * Approve or Reject a request (Admin).
     */
    public function update(Request $request, $id)
    {
        // Security: Only Admins can update status
        if (!Auth::user()->hasRole('Super Admin') && !Auth::user()->hasRole('Library Admin')) {
            abort(403, 'Unauthorized action.');
        }

        $bookRequest = BookRequest::findOrFail($id);

        $request->validate([
            'status' => 'required|in:APPROVED,REJECTED,DONE',
            'admin_note' => 'nullable|string',
        ]);

        $oldData = $bookRequest->toArray();

        $bookRequest->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        $auditAction = 'UPDATE_REQUEST';
        if ($request->status === 'APPROVED') $auditAction = 'APPROVE_REQUEST';
        if ($request->status === 'REJECTED') $auditAction = 'REJECT_REQUEST';

        // Calculate changes
        $changes = $bookRequest->getChanges();
        $oldValues = [];
        $newValues = [];
        
        foreach ($changes as $key => $value) {
            $oldValues[$key] = $oldData[$key] ?? null;
            $newValues[$key] = $value;
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->full_name ?? Auth::user()->username,
            'action' => $auditAction,
            'book_id' => $bookRequest->book_id,
            'metadata_json' => [
                'request_id' => $bookRequest->id, 
                'status' => $request->status,
                'old' => $oldValues,
                'new' => $newValues
            ]
        ]);

        // Notify Student
        $bookRequest->user->notify(new RequestStatusNotification($bookRequest));

        return back()->with('success', "Request marked as {$request->status}.");
    }
    public function show($id)
    {
        $bookRequest = BookRequest::with(['user', 'book', 'messages.sender'])->findOrFail($id);

        // Security: Ensure user owns request or is admin
        $isAdmin = Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Library Admin');
        
        if (!$isAdmin && $bookRequest->user_id !== Auth::id()) {
            abort(403);
        }

        return view('book_requests.show', compact('bookRequest'));
    }

    public function sendMessage(Request $request, $id)
    {
        $bookRequest = BookRequest::findOrFail($id);

        // Security: Ensure user owns request or is admin
        $isAdmin = Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Library Admin');
        if (!$isAdmin && $bookRequest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'message' => [
                'required',
                'string',
                'max:1000',
                function ($attribute, $value, $fail) {
                    $isAdmin = Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Library Admin');
                    if (!$isAdmin) {
                        // Regex to detect URLs (http, https, www)
                        if (preg_match('/(http:\/\/|https:\/\/|www\.)/i', $value)) {
                            $fail('عذراً، غير مسموح بإرسال الروابط الخارجية.');
                        }
                    }
                },
            ],
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240', // Max 10MB
        ]);

        $attachmentPath = null;
        $isAdmin = Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Library Admin');
        
        if ($isAdmin && $request->hasFile('attachment')) {
            $file = $request->file('attachment');
            // Store in 'public' disk (storage/app/public/attachments)
            // This returns 'attachments/filename.ext'
            $path = $file->store('attachments', 'public'); 
            $attachmentPath = $path;
        }

        $message = $bookRequest->messages()->create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'attachment_path' => $attachmentPath,
        ]);

        // Notify the other party
        // If sender is the Student Owner -> Notify Admins
        // If sender is NOT the Owner (Admin) -> Notify Student
        if ($bookRequest->user_id == Auth::id()) {
             $admins = User::all()->filter(function ($user) {
                return $user->hasRole('Super Admin') || $user->hasRole('Library Admin');
            });
            Notification::send($admins, new \App\Notifications\NewMessageNotification($message));
        } else {
            $bookRequest->user->notify(new \App\Notifications\NewMessageNotification($message));
        }

        return back()->with('success', 'تم إرسال الرسالة.');
    }
}
