<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index(): void
    {
        $userId = (int) Auth::id();

        $this->json([
            'notifications' => Notification::forUser($userId, 10),
            'unread_count' => Notification::unreadCount($userId),
        ]);
    }

    public function markRead(string $id): void
    {
        Notification::update((int) $id, ['is_read' => 1]);
        $this->json(['ok' => true]);
    }
}
