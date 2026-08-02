<?php

namespace App\Helpers;

use ZipArchive;

/**
 * Minimal .xlsx (Office Open XML) reader using only PHP's built-in ZipArchive
 * and SimpleXML/DOM extensions — no Composer/PhpSpreadsheet dependency.
 * Reads the first worksheet only, resolving shared strings, and returns every
 * row as a plain array of string cell values (numbers/dates come through as
 * their raw string form).
 */
class XlsxReader
{
    /** @return array<int, array<int, string>> */
    public static function read(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \RuntimeException('Unable to open the .xlsx file — it may be corrupt.');
        }

        $sharedStrings = self::readSharedStrings($zip);
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw new \RuntimeException('The .xlsx file has no readable worksheet.');
        }

        $xml = simplexml_load_string($sheetXml);
        if ($xml === false) {
            throw new \RuntimeException('The .xlsx worksheet XML could not be parsed.');
        }

        $rows = [];
        foreach ($xml->sheetData->row as $row) {
            $rowIndex = (int) $row['r'] - 1;
            $cells = [];

            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];
                $colIndex = self::columnIndexFromRef($ref);
                $type = (string) $cell['t'];
                $value = isset($cell->v) ? (string) $cell->v : '';

                if ($type === 's') {
                    $value = $sharedStrings[(int) $value] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = isset($cell->is->t) ? (string) $cell->is->t : '';
                }

                $cells[$colIndex] = $value;
            }

            if (empty($cells)) {
                continue;
            }

            $maxCol = max(array_keys($cells));
            $ordered = [];
            for ($i = 0; $i <= $maxCol; $i++) {
                $ordered[] = $cells[$i] ?? '';
            }

            $rows[$rowIndex] = $ordered;
        }

        ksort($rows);
        return array_values($rows);
    }

    /** @return array<int, string> */
    private static function readSharedStrings(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($xml === false) {
            return [];
        }

        $sx = simplexml_load_string($xml);
        $strings = [];
        foreach ($sx->si as $si) {
            if (isset($si->t)) {
                $strings[] = (string) $si->t;
            } else {
                // Rich text runs: concatenate every <r><t> fragment.
                $text = '';
                foreach ($si->r as $run) {
                    $text .= (string) $run->t;
                }
                $strings[] = $text;
            }
        }

        return $strings;
    }

    /** Converts a cell reference like "C7" into a zero-based column index (2). */
    private static function columnIndexFromRef(string $ref): int
    {
        preg_match('/^([A-Z]+)/', $ref, $m);
        $letters = $m[1] ?? 'A';
        $index = 0;
        foreach (str_split($letters) as $char) {
            $index = $index * 26 + (ord($char) - 64);
        }
        return $index - 1;
    }
}
