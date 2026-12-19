<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\ErpAlertNotification;

class ErpNotificationSender
{
    public static function toRoles(
        array $roles,
        string $key,
        string $title,
        string $message,
        string $severity = 'info',
        ?string $url = null
    ): void {
        $users = User::whereIn('role', $roles)
            ->where('is_active', true)
            ->get();

        foreach ($users as $user) {
            self::send(
                $user,
                $key,
                $title,
                $message,
                $severity,
                $url
            );
        }
    }

    public static function toUser(
        ?int $userId,
        string $key,
        string $title,
        string $message,
        string $severity = 'info',
        ?string $url = null
    ): void {
        if (!$userId) {
            return;
        }

        $user = User::where('id', $userId)
            ->where('is_active', true)
            ->first();

        if (!$user) {
            return;
        }

        self::send(
            $user,
            $key,
            $title,
            $message,
            $severity,
            $url
        );
    }

    private static function send(
        User $user,
        string $key,
        string $title,
        string $message,
        string $severity,
        ?string $url
    ): void {
        $exists = $user->notifications()
            ->where('type', ErpAlertNotification::class)
            ->where('data->key', $key)
            ->exists();

        if ($exists) {
            return;
        }

        $user->notify(
            new ErpAlertNotification(
                $key,
                $title,
                $message,
                $severity,
                $url
            )
        );
    }
}
