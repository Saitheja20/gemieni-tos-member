<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LegacyPasswordChecker
{
    /**
     * Authenticates a user with support for legacy MD5, plain mobile numbers,
     * and modern Laravel Bcrypt hashes. Automatically upgrades legacy passwords
     * to secure Laravel hashes upon successful authentication.
     *
     * SECURITY: Never logs or exposes raw passwords or hashes.
     */
    public static function checkAndRehash(User $user, string $password): bool
    {
        $currentPasswordHash = $user->password;

        // 1. Check if it's an MD5 hash (32 hex characters)
        if (strlen($currentPasswordHash) === 32 && ctype_xdigit($currentPasswordHash)) {
            if (strtolower($currentPasswordHash) === strtolower(md5($password))) {
                $user->password = Hash::make($password);
                $user->save();
                Log::info("Successfully upgraded legacy MD5 password hash for user ID: {$user->id}");
                return true;
            }
            return false;
        }

        // 2. Check if it's a modern Laravel hash (starts with $2y$, $2a$, etc.)
        if (str_starts_with($currentPasswordHash, '$2')) {
            if (Hash::check($password, $currentPasswordHash)) {
                return true;
            }
            return false;
        }

        // 3. Legacy Plaintext Mobile number check (or any unhashed plaintext)
        if ($currentPasswordHash === $password) {
            $user->password = Hash::make($password);
            $user->save();
            Log::info("Successfully upgraded plaintext password for user ID: {$user->id}");
            return true;
        }

        return false;
    }
}
