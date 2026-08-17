<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InspectLegacySchemaCommand extends Command
{
    protected $signature = 'tsos:inspect-legacy-schema';
    protected $description = 'Inspect legacy database schema and table structures safely (Read-Only)';

    public function handle()
    {
        $tables = [
            'tbl_users',
            'membership',
            'DoctorProfile',
            'DoctorFamily',
            'DoctorPressionalDetails',
            'DoctorPublications',
            'DoctorAwards',
            'abstract_submission',
            'MemberPaymentDetails',
        ];

        $this->info('========================================================');
        $this->info('          LEGACY DATABASE SCHEMA INSPECTION             ');
        $this->info('========================================================');

        foreach ($tables as $table) {
            $this->newLine();
            $this->comment("Table: {$table}");
            try {
                $columns = DB::connection('legacy')->select("DESCRIBE `{$table}`");
                $data = [];
                foreach ($columns as $col) {
                    $data[] = [
                        'Field' => $col->Field,
                        'Type' => $col->Type,
                        'Null' => $col->Null,
                        'Key' => $col->Key,
                        'Default' => $col->Default ?? 'NULL',
                        'Extra' => $col->Extra ?? '',
                    ];
                }
                $this->table(['Field', 'Type', 'Null', 'Key', 'Default', 'Extra'], $data);
            } catch (\Exception $e) {
                $this->error("Failed to describe table {$table}: " . $e->getMessage());
            }
        }

        return 0;
    }
}
