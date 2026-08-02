<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Customer;
use App\Models\Followup;
use App\Models\Order;
use App\Models\SalesVisit;

class DashboardController extends Controller
{
    public function index(): void
    {
        $user = Auth::user();
        $role = $user['role_name'];
        $isSalesRole = in_array($role, ['sales_executive'], true);
        $isCrmRole = in_array($role, ['crm_executive'], true);

        $execFilter = $isSalesRole ? (int) $user['id'] : null;
        $crmFilter = $isCrmRole ? (int) $user['id'] : null;

        $stats = [
            'today_orders'      => Order::countToday(),
            'pending_orders'    => Order::countPending(),
            'today_followups'   => Followup::countDueToday($crmFilter),
            'today_visits'      => SalesVisit::countToday($execFilter),
            'today_calls'       => Customer::rawOne(
                "SELECT COUNT(*) c FROM followups WHERE channel = 'call' AND followup_date = CURDATE()"
            )['c'] ?? 0,
            'today_meetings'    => SalesVisit::countToday($execFilter),
        ];

        $customerCounts = Customer::dashboardCounts();
        $customerCounts['not_ordering_count'] = Customer::count(['status' => 'not_ordering']);

        $statusCounts = Customer::statusCounts();
        $flagCounts = Customer::flagCounts();

        $recentOrders = Order::listWithCustomer(8);
        $dueFollowups = Followup::dueToday($crmFilter);

        $this->view('dashboard.index', [
            'title' => 'Dashboard',
            'stats' => $stats,
            'customerCounts' => $customerCounts,
            'statusCounts' => $statusCounts,
            'flagCounts' => $flagCounts,
            'recentOrders' => $recentOrders,
            'dueFollowups' => array_slice($dueFollowups, 0, 8),
        ]);
    }

    public function chartData(): void
    {
        $status = Customer::statusCounts();
        $flag = Customer::flagCounts();

        $this->json([
            'status' => ['labels' => array_map(fn($r) => status_label($r['status']), $status), 'data' => array_column($status, 'total')],
            'flag'   => ['labels' => array_column($flag, 'flag'), 'data' => array_column($flag, 'total')],
        ]);
    }
}
