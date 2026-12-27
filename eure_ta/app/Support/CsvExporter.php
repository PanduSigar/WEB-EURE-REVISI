<?php

namespace App\Support;

use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExporter
{
    public static function download(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(static function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'wb');

            if ($handle === false) {
                throw new RuntimeException('Unable to open the CSV output stream.');
            }

            try {
                if (fwrite($handle, "\xEF\xBB\xBF") === false) {
                    throw new RuntimeException('Unable to write the CSV UTF-8 BOM.');
                }

                self::writeRow($handle, $headers);
                foreach ($rows as $row) {
                    self::writeRow($handle, $row);
                }
            } finally {
                fclose($handle);
            }
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private static function writeRow($handle, array $row): void
    {
        $safeRow = array_map(static function ($value) {
            if (! is_string($value)) {
                return $value;
            }

            $startsWithFormula = preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1;
            $startsWithControl = preg_match('/^[\t\r\n]/', $value) === 1;

            return $startsWithFormula || $startsWithControl ? "'" . $value : $value;
        }, $row);

        if (fputcsv($handle, $safeRow) === false) {
            throw new RuntimeException('Unable to write a CSV row.');
        }
    }
}
