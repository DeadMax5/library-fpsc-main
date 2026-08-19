<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->notifications();

        // Filter by Search (Message content inside data)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('data', 'LIKE', "%$search%");
        }

        // Filter by Status (Read/Unread)
        if ($request->filled('status')) {
            if ($request->status == 'unread') {
                $query->whereNull('read_at');
            } elseif ($request->status == 'read') {
                $query->whereNotNull('read_at');
            }
        }

        // Filter by Date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $notifications = $query->paginate(15)->withQueryString();
        
        // Only mark displayed unread notifications as read (Optional, usually we mark all unread as read on visit)
        // For now, let's keep the behavior of marking all as read to avoid complexity, 
        // OR better, do not mark as read automatically if we are searching/filtering to avoid losing 'unread' state of others.
        // Let's stick to standard: Mark unread as read when visiting the main index without filters, or maybe just mark the ones shown?
        // Laravel's standard is markAsRead() on the collection.
        // Let's mark ONLY the unread ones in the current paginated view to be safe.
        $notifications->whereNull('read_at')->markAsRead();

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        // Redirect based on type or data
        $requestId = $notification->data['request_id'] ?? null;
        
        if ($requestId) {
            return redirect()->route('requests.show', $requestId);
        }

        return back();
    }


}
