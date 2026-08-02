<?php

namespace App\Services;

use App\Helpers\CsvReader;
use App\Helpers\XlsxReader;
use App\Models\Customer;
use App\Models\CustomerHistory;
use App\Models\ImportLog;

/**
 * Excel (.xlsx) / CSV customer import.
 *
 * Duplicate detection: a row matches an existing customer if its Customer
 * Code matches, or (failing that) its Mobile Number matches. Rows that don't
 * match anything are inserted as new customers; rows that do match follow
 * the caller's chosen strategy — "update" (fill in any non-blank imported
 * fields) or "skip" (leave the existing record untouched).
 */
class CustomerImportService
{
    private const FIELD_MAP = [
        'customer code' => 'customer_code',
        'company name' => 'company_name',
        'outlet name' => 'outlet_name',
        'customer name' => 'customer_name',
        'owner name' => 'owner_name',
        'mobile number' => 'mobile',
        'mobile' => 'mobile',
        'alternate mobile' => 'alternate_mobile',
        'whatsapp number' => 'whatsapp',
        'whatsapp' => 'whatsapp',
        'email' => 'email',
        'gst number' => 'gst',
        'gst' => 'gst',
        'address' => 'address',
        'area' => 'area',
        'city' => 'city',
        'district' => 'district',
        'state' => 'state',
        'pincode' => 'pincode',
        'customer type' => 'customer_type',
        'corporate/retail' => 'customer_type',
        'sales territory' => 'territory',
        'territory' => 'territory',
        'last order date' => 'last_order_date',
        'last order amount' => 'last_order_amount',
        'average order cycle' => 'avg_order_cycle_days',
        'avg order cycle' => 'avg_order_cycle_days',
        'customer status' => 'status',
    ];

    public function import(string $filePath, string $originalName, string $duplicateStrategy, ?int $actorId): array
    {
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $rows = $ext === 'csv' ? CsvReader::read($filePath) : XlsxReader::read($filePath);

        if (empty($rows)) {
            throw new \RuntimeException('The file is empty.');
        }

        $header = array_shift($rows);
        $columnMap = $this->mapColumns($header);

        $summary = ['total' => 0, 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => []];

        foreach ($rows as $i => $row) {
            $rowNumber = $i + 2; // header is row 1, data starts at row 2
            if ($this->isBlankRow($row)) {
                continue;
            }
            $summary['total']++;

            try {
                $data = $this->mapRow($row, $columnMap);
                $this->importRow($data, $duplicateStrategy, $actorId, $summary);
            } catch (\Throwable $e) {
                $summary['failed'][] = ['row' => $rowNumber, 'reason' => $e->getMessage()];
            }
        }

        ImportLog::record($originalName, $summary, $actorId);

        return $summary;
    }

    private function mapColumns(array $header): array
    {
        $map = [];
        foreach ($header as $index => $label) {
            $normalized = strtolower(trim((string) $label));
            if (isset(self::FIELD_MAP[$normalized])) {
                $map[$index] = self::FIELD_MAP[$normalized];
            }
        }
        return $map;
    }

    private function isBlankRow(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }
        return true;
    }

    private function mapRow(array $row, array $columnMap): array
    {
        $data = [];
        foreach ($columnMap as $index => $field) {
            $data[$field] = trim((string) ($row[$index] ?? ''));
        }

        $customerName = $data['customer_name'] ?? '';
        $companyName = $data['company_name'] ?? '';
        if ($customerName === '' && $companyName === '') {
            throw new \RuntimeException('Missing both Customer Name and Company Name.');
        }
        if ($customerName === '') {
            $data['customer_name'] = $companyName;
        }

        $data['customer_type'] = $this->normalizeCustomerType($data['customer_type'] ?? '');
        $data['status'] = $this->normalizeStatus($data['status'] ?? '');

        if (!empty($data['last_order_date'])) {
            $ts = strtotime($data['last_order_date']);
            $data['last_order_date'] = $ts ? date('Y-m-d', $ts) : '';
        }
        if (!empty($data['last_order_amount'])) {
            $data['last_order_amount'] = (string) (float) preg_replace('/[^0-9.]/', '', $data['last_order_amount']);
        }
        if (!empty($data['avg_order_cycle_days'])) {
            $data['avg_order_cycle_days'] = (string) (int) preg_replace('/[^0-9]/', '', $data['avg_order_cycle_days']);
        }

        return $data;
    }

    private function importRow(array $data, string $duplicateStrategy, ?int $actorId, array &$summary): void
    {
        $existing = $this->findDuplicate($data);

        if ($existing) {
            if ($duplicateStrategy === 'skip') {
                $summary['skipped']++;
                return;
            }

            $update = [];
            foreach ($data as $field => $value) {
                if ($field === 'customer_code' || $value === '') {
                    continue;
                }
                $update[$field] = $value;
            }

            if (!empty($update)) {
                Customer::update((int) $existing['id'], $update);
                CustomerHistory::log((int) $existing['id'], 'updated', 'Customer updated via Excel/CSV import', $actorId);
            }
            $summary['updated']++;
            return;
        }

        $insert = [];
        foreach ($data as $field => $value) {
            $insert[$field] = $value !== '' ? $value : null;
        }
        $insert['customer_type'] = $insert['customer_type'] ?: 'retail';
        $insert['status'] = $insert['status'] ?: 'unassigned';
        $insert['customer_code'] = $insert['customer_code'] ?: Customer::generateCustomerCode();
        $insert['created_by'] = $actorId;

        $id = Customer::insert($insert);
        CustomerHistory::log($id, 'created', 'Customer created via Excel/CSV import', $actorId);
        $summary['imported']++;
    }

    private function findDuplicate(array $data): ?array
    {
        if (!empty($data['customer_code'])) {
            $found = Customer::whereFirst(['customer_code' => $data['customer_code']]);
            if ($found) {
                return $found;
            }
        }
        if (!empty($data['mobile'])) {
            $found = Customer::whereFirst(['mobile' => $data['mobile']]);
            if ($found) {
                return $found;
            }
        }
        return null;
    }

    private function normalizeCustomerType(string $value): string
    {
        $v = strtolower(trim($value));
        return in_array($v, ['corporate', 'retail'], true) ? $v : '';
    }

    private function normalizeStatus(string $value): string
    {
        $v = strtolower(str_replace(' ', '_', trim($value)));
        return in_array($v, Customer::STATUSES, true) ? $v : '';
    }
}
