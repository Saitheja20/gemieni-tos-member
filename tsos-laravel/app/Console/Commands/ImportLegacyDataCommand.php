<?php

namespace App\Console\Commands;

use App\Services\Import\LegacyImportService;
use Illuminate\Console\Command;

class ImportLegacyDataCommand extends Command
{
    protected $signature = 'tsos:import-legacy {--dry-run : Simulate the import without changing the database}';
    protected $description = 'Import data from CodeIgniter 3 legacy database to Laravel 13';

    public function handle(LegacyImportService $importer)
    {
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->info('--- DRY RUN MODE: No data will be modified ---');
        } else {
            $this->warn('--- REAL IMPORT MODE: Legacy data will be written to Laravel DB ---');
            if (!$this->confirm('Are you sure you want to proceed?')) {
                return 0;
            }
        }

        $result = $importer->execute($dryRun);

        $this->table(
            ['Table', 'Found', 'Imported', 'Updated', 'Skipped', 'Failed'],
            collect($result['stats'])->map(fn($s, $t) => array_merge(['table' => $t], $s))
        );

        if (!empty($result['discardedProfiles'])) {
            $this->newLine();
            $this->warn('--- DISCARDED / AUDITED PROFILES (MemberID NULL) ---');
            $this->table(['Table', 'Legacy ID', 'Reason'], $result['discardedProfiles']);
        }

        if (!empty($result['failures'])) {
            $this->error('Some errors occurred:');
            foreach ($result['failures'] as $failure) {
                $this->line("Table: {$failure['table']} | Error: " . ($failure['error'] ?? $failure['reason'] ?? 'Unknown error'));
            }
        }

        $this->info('Import process completed.');
        return 0;
    }
}
