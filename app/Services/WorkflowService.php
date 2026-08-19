<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use App\Models\WorkflowTransition;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Exception;

class WorkflowService
{
    public function submitForReview(Book $book, User $actor)
    {
        if ($book->publish_status !== 'DRAFT' && $book->publish_status !== 'REJECTED') {
            throw new Exception("Book must be Draft or Rejected to submit for review.");
        }

        $this->changeStatus($book, 'IN_REVIEW', $actor, "Submitted for review");
    }

    public function approveAndPublish(Book $book, User $actor, ?string $comment = null)
    {
        if ($book->publish_status !== 'IN_REVIEW') {
            throw new Exception("Book must be In Review to publish.");
        }

        $this->changeStatus($book, 'PUBLISHED', $actor, $comment ?? "Approved and Published");
        $book->published_at = now();
        $book->save();
    }

    public function reject(Book $book, User $actor, string $reason)
    {
        if ($book->publish_status !== 'IN_REVIEW') {
            throw new Exception("Book must be In Review to reject.");
        }

        $this->changeStatus($book, 'REJECTED', $actor, $reason);
    }

    public function returnToDraft(Book $book, User $actor, string $reason)
    {
        $this->changeStatus($book, 'DRAFT', $actor, $reason);
    }

    private function changeStatus(Book $book, string $newStatus, User $actor, ?string $comment)
    {
        DB::transaction(function () use ($book, $newStatus, $actor, $comment) {
            $oldStatus = $book->publish_status;
            
            // 1. Update Book
            $book->publish_status = $newStatus;
            $book->save();

            // 2. Log Transition
            WorkflowTransition::create([
                'book_id' => $book->id,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'actor_user_id' => $actor->id,
                'actor_name' => $actor->full_name, // Snapshot name
                'comment' => $comment,
            ]);

            // 3. Security Log
            AuditLog::create([
                'user_id' => $actor->id,
                'user_name' => $actor->full_name ?? $actor->username,
                'action' => 'CHANGE_STATUS_' . $newStatus,
                'book_id' => $book->id,
                'metadata_json' => ['old_status' => $oldStatus, 'comment' => $comment],
            ]);
        });
    }
}
