<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\ImportLog;
use App\Services\CustomerImportService;

class CustomerImportController extends Controller
{
    private const TEMPLATE_HEADERS = [
        'Customer Code', 'Company Name', 'Outlet Name', 'Owner Name', 'Mobile Number',
        'Alternate Mobile', 'WhatsApp Number', 'Email', 'GST Number', 'Address', 'Area',
        'City', 'District', 'State', 'Pincode', 'Customer Type', 'Sales Territory',
        'Last Order Date', 'Last Order Amount', 'Average Order Cycle', 'Customer Status',
    ];

    public function index(): void
    {
        $this->view('customers.import', [
            'title' => 'Import Customers',
            'recentImports' => ImportLog::recent(10),
        ]);
    }

    public function template(): void
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="customer_import_template.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, self::TEMPLATE_HEADERS);
        fputcsv($out, [
            '', 'Sunrise Traders Pvt Ltd', 'Sunrise Traders - MG Road', 'Rakesh Mehta', '9812300001',
            '', '9812300001', 'contact@sunrisetraders.in', '27AAAAA0000A1Z5', '12 MG Road', 'MG Road',
            'Mumbai', 'Mumbai City', 'Maharashtra', '400001', 'Corporate', 'West Zone',
            '2026-07-20', '45000', '30', 'Ordered',
        ]);
        fclose($out);
        exit;
    }

    public function import(): void
    {
        if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $this->flash('error', 'Please choose a valid .xlsx or .csv file to upload.');
            $this->redirect('/customers/import');
        }

        $originalName = $_FILES['file']['name'];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx', 'csv'], true)) {
            $this->flash('error', 'Only .xlsx or .csv files are supported.');
            $this->redirect('/customers/import');
        }

        $strategy = $this->input('duplicate_strategy', 'update') === 'skip' ? 'skip' : 'update';

        try {
            $summary = (new CustomerImportService())->import(
                $_FILES['file']['tmp_name'],
                $originalName,
                $strategy,
                Auth::id()
            );
        } catch (\Throwable $e) {
            $this->flash('error', 'Import failed: ' . $e->getMessage());
            $this->redirect('/customers/import');
        }

        $this->view('customers.import_result', [
            'title' => 'Import Summary',
            'filename' => $originalName,
            'summary' => $summary,
        ]);
    }
}
