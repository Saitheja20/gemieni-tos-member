<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\LegacyPasswordChecker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LegacyAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_authenticate_modern_laravel_hash()
    {
        $password = 'SecurePassword123';
        $user = User::create([
            'email'    => 'modern@tsos.co.in',
            'password' => Hash::make($password),
            'name'     => 'Modern User',
            'lm_no'    => 'LM1001',
        ]);

        $this->assertTrue(LegacyPasswordChecker::checkAndRehash($user, $password));
    }

    public function test_can_authenticate_and_upgrade_legacy_md5_password()
    {
        $password = 'md5password';
        $user = User::create([
            'email'    => 'md5@tsos.co.in',
            'password' => md5($password), // Legacy MD5 hash
            'name'     => 'MD5 User',
            'lm_no'    => 'LM1002',
        ]);

        $this->assertTrue(LegacyPasswordChecker::checkAndRehash($user, $password));

        // Verify password was automatically rehashed to Bcrypt
        $user->refresh();
        $this->assertTrue(Hash::check($password, $user->password));
    }

    public function test_can_authenticate_and_upgrade_legacy_plain_mobile_password()
    {
        $password = '9848304001';
        $user = User::create([
            'email'    => 'mobile@tsos.co.in',
            'password' => $password, // Legacy plaintext mobile password
            'name'     => 'Mobile User',
            'lm_no'    => 'LM1003',
            'mobile'   => $password,
        ]);

        $this->assertTrue(LegacyPasswordChecker::checkAndRehash($user, $password));

        // Verify password was automatically upgraded to Bcrypt
        $user->refresh();
        $this->assertTrue(Hash::check($password, $user->password));
    }

    public function test_rejects_invalid_password()
    {
        $user = User::create([
            'email'    => 'fail@tsos.co.in',
            'password' => md5('correctpassword'),
            'name'     => 'Fail User',
            'lm_no'    => 'LM1004',
        ]);

        $this->assertFalse(LegacyPasswordChecker::checkAndRehash($user, 'wrongpassword'));
    }
}
