<?php

namespace App\Services;

use App\Models\Membership;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MembershipService
{
    /**
     * Approve or reject membership application
     */
    public function updateApprovalStatus(int $membershipId, int $status): bool
    {
        $membership = Membership::findOrFail($membershipId);
        
        $membership->update([
            'approve'      => $status,
            'approveddate' => now()->format('d-m-Y h:i:sa'),
        ]);

        // If approved (status == 1), create or sync user account
        if ($status === 1) {
            $user = User::firstOrCreate(
                ['lm_no' => $membership->memberid],
                [
                    'name'     => $membership->fname,
                    'email'    => $membership->email,
                    'mobile'   => $membership->Mobile,
                    'password' => Hash::make($membership->Mobile), // Default initial password is mobile
                    'photo'    => $membership->Photo,
                    'roleId'   => 2, // Life Member
                ]
            );

            // Assign Life Member Spatie role if configured
            if (method_exists($user, 'assignRole')) {
                $user->syncRoles(['Member']);
            }

            // Send notification SMS
            if (!empty($membership->Mobile)) {
                $this->sendApprovalSms($membership->fname, $membership->memberid, $membership->Mobile);
            }
        } elseif ($status === -1) {
            // If rejected, soft delete or remove corresponding user account
            User::where('lm_no', $membership->memberid)->delete();
        }

        return true;
    }

    private function sendApprovalSms(string $name, string $memberId, string $mobile): void
    {
        $message = "Dear Dr {$name}, Your membership id from TOS is {$memberId}. Please visit https://tsos.co.in/drprofile/admin/ to update your profile.";
        
        try {
            Http::get('http://9ksms.pointsms.in/API/sms.php', [
                'username'  => 'tsos',
                'password'  => '123456',
                'from'      => 'TSOSEC',
                'to'        => $mobile,
                'msg'       => urlencode($message),
                'type'      => 1,
                'dnd_check' => 0,
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to send membership approval SMS: " . $e->getMessage());
        }
    }
}
