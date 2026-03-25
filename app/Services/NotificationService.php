<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public static function notify(
        int $userId,
        string $title,
        string $message,
        ?string $type = null,
        ?int $relatedId = null,
        ?string $relatedType = null
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'related_id' => $relatedId,
            'related_type' => $relatedType,
        ]);
    }
}
