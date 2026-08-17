<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Membership;
use App\Models\DoctorProfile;
use App\Models\DoctorFamily;
use App\Models\DoctorProfession;
use App\Models\DoctorPublication;
use App\Models\DoctorAward;
use App\Models\AbstractSubmission;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class CreateTestUserCommand extends Command
{
    protected $signature = 'tsos:create-test-user {--remove : Remove the test user instead of creating it}';
    protected $description = 'Create a safe local dummy test user for previewing authentication and dashboard access';

    public function handle()
    {
        $email = 'test@tsos.local';

        if ($this->option('remove')) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $user->delete();
                $this->info("Test user [{$email}] successfully removed.");
            } else {
                $this->warn("Test user [{$email}] not found.");
            }
            return 0;
        }

        $password = 'TestPassword2026!';

        // Create or update idempotent dummy user
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name'      => 'Test Doctor (Dummy)',
                'password'  => Hash::make($password),
                'lm_no'     => 'LMTEST999',
                'mobile'    => '9876543210',
                'roleId'    => 2,
                'isDeleted' => 0,
            ]
        );

        // Create corresponding membership record
        Membership::updateOrCreate(
            ['memberid' => 'LMTEST999'],
            [
                'randomid'       => 'RANDTEST999',
                'fname'          => 'Test Doctor (Dummy)',
                'email'          => $email,
                'Mobile'         => '9876543210',
                'membership'     => 'Applied for Life Member',
                'payment_status' => 'YES',
                'approve'        => 1,
            ]
        );

        // Create corresponding doctor profile
        DoctorProfile::updateOrCreate(
            ['Memberid' => 'LMTEST999'],
            [
                'randomid'   => 'RANDTEST999',
                'FullName'   => 'Test Doctor (Dummy)',
                'Email'      => $email,
                'Mobile'     => '9876543210',
                'Gender'     => 'Male',
                'DateofBirth'=> '1980-01-01',
                'Date'       => now()->toDateString(),
            ]
        );

        $this->newLine();
        $this->info('========================================================');
        $this->info('       LOCAL DUMMY TEST USER CREATED SUCCESSFULLY       ');
        $this->info('========================================================');
        $this->line(" Email:    <comment>{$email}</comment>");
        $this->line(" Password: <comment>{$password}</comment>");
        $this->line(" Member ID:<comment>LMTEST999</comment>");
        $this->info('========================================================');
        $this->line('You can now start the server with: <info>php artisan serve</info>');
        $this->line('and log in at <info>http://127.0.0.1:8000/login</info>');
        $this->info('========================================================');
        $this->newLine();

        return 0;
    }
}
