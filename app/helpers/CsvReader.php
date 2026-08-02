<?php

namespace App\Helpers;

class CsvReader
{
    /** @return array<int, array<int, string>> */
    public static function read(string $filePath): array
    {
        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            throw new \RuntimeException('Unable to open the CSV file.');
        }

        // Strip a UTF-8 BOM if present so the header row matches cleanly.
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            $rows[] = $row;
        }
        fclose($handle);

        return $rows;
    }
}
