<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Customer;

class ReportController extends Controller
{
    private const TYPES = [
        'status'          => 'Status Wise Customers',
        'not_ordering'    => 'Not Ordering Report',
        'pending_followup'=> 'Pending Follow-up Report',
        'visits'          => 'Visit Report',
        'sales_executive' => 'Sales Executive Wise Report',
        'crm_executive'   => 'CRM Executive Wise Report',
        'area'            => 'Area / City Wise Report',
        'orders'          => 'Sales (Orders) Report',
    ];

    public function index(): void
    {
        $type = $this->input('type', 'status');
        if (!array_key_exists($type, self::TYPES)) {
            $type = 'status';
        }

        $from = $this->input('from') ?: date('Y-m-01');
        $to = $this->input('to') ?: date('Y-m-d');

        $this->view('reports.index', [
            'title' => 'Reports',
            'types' => self::TYPES,
            'type' => $type,
            'from' => $from,
            'to' => $to,
            'rows' => $this->buildReport($type, $from, $to),
        ]);
    }

    public function data(): void
    {
        $type = $this->input('type', 'status');
        $from = $this->input('from') ?: date('Y-m-01');
        $to = $this->input('to') ?: date('Y-m-d');

        $this->json(['rows' => $this->buildReport($type, $from, $to)]);
    }

    private function buildReport(string $type, string $from, string $to): array
    {
        return match ($type) {
            'status' => Customer::raw('SELECT status, COUNT(*) AS total FROM customers GROUP BY status ORDER BY total DESC'),
            'not_ordering' => Customer::raw("SELECT customer_name, company_name, city, mobile, last_order_date FROM customers WHERE status = 'not_ordering' ORDER BY last_order_date ASC"),
            'pending_followup' => Customer::raw(
                "SELECT c.customer_name, c.company_name, f.followup_date, f.channel, u.name AS assigned_to
                 FROM followups f JOIN customers c ON c.id = f.customer_id
                 LEFT JOIN users u ON u.id = f.assigned_to
                 WHERE f.status = 'pending' ORDER BY f.followup_date ASC"
            ),
            'visits' => Customer::raw(
                "SELECT v.visit_date, c.customer_name, c.company_name, u.name AS executive, v.visit_status, v.distance_km
                 FROM sales_visits v JOIN customers c ON c.id = v.customer_id JOIN users u ON u.id = v.sales_executive_id
                 WHERE v.visit_date BETWEEN ? AND ? ORDER BY v.visit_date DESC",
                [$from, $to]
            ),
            'sales_executive' => Customer::raw(
                "SELECT u.name AS executive, COUNT(v.id) AS visits, SUM(v.visit_status = 'ordered') AS orders_closed
                 FROM users u LEFT JOIN sales_visits v ON v.sales_executive_id = u.id AND v.visit_date BETWEEN ? AND ?
                 JOIN roles r ON r.id = u.role_id WHERE r.name = 'sales_executive'
                 GROUP BY u.id, u.name",
                [$from, $to]
            ),
            'crm_executive' => Customer::raw(
                "SELECT u.name AS executive, COUNT(f.id) AS followups, SUM(f.status = 'done') AS completed
                 FROM users u LEFT JOIN followups f ON f.assigned_to = u.id AND f.followup_date BETWEEN ? AND ?
                 JOIN roles r ON r.id = u.role_id WHERE r.name = 'crm_executive'
                 GROUP BY u.id, u.name",
                [$from, $to]
            ),
            'area' => Customer::raw('SELECT city, COUNT(*) AS total_customers, SUM(status = "ordered") AS ordered, SUM(status = "not_ordering") AS not_ordering FROM customers GROUP BY city ORDER BY total_customers DESC'),
            'orders' => Customer::raw(
                "SELECT o.order_no, o.order_date, c.customer_name, c.company_name, o.total_amount
                 FROM orders o JOIN customers c ON c.id = o.customer_id
                 WHERE o.order_date BETWEEN ? AND ? ORDER BY o.order_date DESC",
                [$from, $to]
            ),
            default => [],
        };
    }
}
