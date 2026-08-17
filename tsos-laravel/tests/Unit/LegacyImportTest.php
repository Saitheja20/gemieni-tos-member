<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\Import\LegacyImportService;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LegacyImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_dry_run_import_stats()
    {
        $importer = new LegacyImportService();
        $result = $importer->execute(true); // dry-run mode

        $this->assertArrayHasKey('stats', $result);
        $this->assertEquals(2354, $result['stats']['users']['found']);
        $this->assertEquals(0, $result['stats']['users']['skipped']); // Should be 0 now after fix
    }
}
