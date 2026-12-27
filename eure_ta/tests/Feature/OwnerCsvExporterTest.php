<?php

namespace Tests\Feature;

use App\Support\CsvExporter;
use Tests\TestCase;

class OwnerCsvExporterTest extends TestCase
{
    public function test_csv_uses_utf8_bom_and_neutralizes_formula_cells(): void
    {
        $response = CsvExporter::download('test.csv', ['name', 'amount'], [
            ['=1+1', -42],
            ["\t@SUM(A1:A2)", 100],
        ]);

        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertSame("\xEF\xBB\xBF", substr($csv, 0, 3));
        $this->assertStringContainsString("'=1+1", $csv);
        $this->assertStringContainsString("'\t@SUM(A1:A2)", $csv);
        $this->assertStringContainsString('-42', $csv);
    }
}
