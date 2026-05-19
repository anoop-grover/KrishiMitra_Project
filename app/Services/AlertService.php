<?php

namespace App\Services;

use App\Models\Alert;

class AlertService
{
    public function createSystemAlert(string $title, string $type, string $severity, string $message, ?int $userId = null): Alert
    {
        return Alert::create([
            'user_id' => $userId,
            'title' => $title,
            'type' => $type,
            'severity' => $severity,
            'message' => $message,
        ]);
    }
}
