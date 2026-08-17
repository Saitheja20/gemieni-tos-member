<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\DoctorProfile;

class AnalyzeImportConflictsCommand extends Command
{
    protected $signature = 'tsos:analyze-conflicts';
    protected $description = 'Analyze skipped records from legacy import';

    public function handle()
    {
        $this->info('Analyzing skipped users...');
        $legacyUsers = DB::connection('legacy')->table('tbl_users')->get();
        $skippedUsers = [];

        foreach ($legacyUsers as $row) {
            if (empty($row->email)) {
                $skippedUsers[] = [
                    'id' => $row->userId,
                    'email' => 'NULL',
                    'reason' => 'Missing email'
                ];
                continue;
            }

            // Check for duplicate emails already in legacy DB
            $dup = $legacyUsers->where('email', $row->email);
            if ($dup->count() > 1) {
                 $skippedUsers[] = [
                    'id' => $row->userId,
                    'email' => $row->email,
                    'reason' => 'Duplicate email in legacy source'
                ];
            }
        }

        $this->table(['ID', 'Email', 'Reason'], $skippedUsers);
        $this->info('Total Users Skipped: ' . count($skippedUsers));

        $this->info('Analyzing skipped DoctorProfiles...');
        $legacyProfiles = DB::connection('legacy')->table('DoctorProfile')->get();
        $skippedProfiles = [];
        foreach ($legacyProfiles as $row) {
            if (empty($row->Memberid)) {
                $skippedProfiles[] = [
                    'id' => $row->Id,
                    'member_id' => 'NULL',
                    'reason' => 'Missing MemberID'
                ];
            }
        }
        $this->table(['ID', 'MemberID', 'Reason'], $skippedProfiles);
    }
}
