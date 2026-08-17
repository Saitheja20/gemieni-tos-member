<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class VerifyLegacyDatabaseCommand extends Command
{
    protected $signature = 'tsos:verify-legacy-db';
    protected $description = 'Safely verify connection and tables on the legacy Hostinger database (Read-Only)';

    public function handle()
    {
        $this->info('Verifying connection to the legacy Hostinger database...');

        try {
            $pdo = DB::connection('legacy')->getPdo();
            $this->info('Connection successful: LEGACY database connection established.');
        } catch (\Exception $e) {
            $this->error('Connection FAILED: ' . $e->getMessage());
            return 1;
        }

        $tables = [
            'tbl_users',
            'membership',
            'DoctorProfile',
            'DoctorFamily',
            'DoctorPressionalDetails',
            'DoctorPublications',
            'DoctorAwards',
            'DoctorfamilyPhoto',
            'abstract_submission',
            'MemberPaymentDetails',
            'tbl_last_login',
        ];

        $report = [];

        foreach ($tables as $table) {
            try {
                $exists = Schema::connection('legacy')->hasTable($table);
                if ($exists) {
                    $count = DB::connection('legacy')->table($table)->count();
                    $report[] = [$table, 'SUCCESS', 'YES', $count];
                } else {
                    $report[] = [$table, 'SUCCESS', 'NO', 0];
                }
            } catch (\Exception $e) {
                $report[] = [$table, 'ERROR', 'FAILED', 0];
            }
        }

        $this->newLine();
        $this->info('========================================================');
        $this->info('             LEGACY DATABASE AUDIT REPORT               ');
        $this->info('========================================================');
        $this->table(['Table Name', 'Connection', 'Exists', 'Row Count'], $report);
        $this->info('========================================================');

        return 0;
    }
}
