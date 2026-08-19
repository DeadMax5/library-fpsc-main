<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Events\Dispatcher;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class AuthLoggerSubscriber
{
    /**
     * Handle user login events.
     */
    public function handleLogin(Login $event): void
    {
        AuditLog::create([
            'user_id' => $event->user->id,
            'user_name' => $event->user->full_name ?? $event->user->username,
            'action' => 'LOGIN',
            'book_id' => null,
            'page_number' => null,
            'metadata_json' => [
                'ip' => Request::ip(),
                'user_agent' => Request::userAgent(),
            ],
        ]);
    }

    /**
     * Handle user logout events.
     */
    public function handleLogout(Logout $event): void
    {
        if ($event->user) {
            AuditLog::create([
                'user_id' => $event->user->id,
                'user_name' => $event->user->full_name ?? $event->user->username,
                'action' => 'LOGOUT',
                'book_id' => null,
                'page_number' => null,
                'metadata_json' => [
                    'ip' => Request::ip(),
                    'user_agent' => Request::userAgent(),
                ],
            ]);
        }
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events): array
    {
        return [
            Login::class => 'handleLogin',
            Logout::class => 'handleLogout',
        ];
    }
}
