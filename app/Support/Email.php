<?php

namespace App\Support;

final class Email
{
    public static function normalize(mixed $email): string
    {
        return is_string($email) ? mb_strtolower(trim($email)) : '';
    }

    public static function isAdminEmail(string $email): bool
    {
        $admin = self::normalize(config('familytask.admin_email'));

        return $admin !== '' && hash_equals($admin, self::normalize($email));
    }
}
