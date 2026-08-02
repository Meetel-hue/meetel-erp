<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Customer;
use App\Models\CustomerHistory;
use App\Models\Followup;
use App\Models\Order;
use App\Services\FollowupService;

class CrmController extends Controller
{
    public function index(): void
    {
        $role = Auth::role();
        $crmId = $role === 'crm_executive' ? Auth::id() : null;

        $newOrders = Order::listWithCustomer(10);
        $todaysFollowups = Followup::dueToday($crmId);
        $todaysCalls = Customer::raw(
            "SELECT h.*, c.customer_name, c.company_name FROM customer_history h
             JOIN customers c ON c.id = h.customer_id
             WHERE h.event_type = 'call' AND DATE(h.created_at) = CURDATE()
             ORDER BY h.created_at DESC"
        );

        $this->view('crm.dashboard', [
            'title' => 'CRM Dashboard',
            'newOrders' => $newOrders,
            'todaysFollowups' => $todaysFollowups,
            'todaysCalls' => $todaysCalls,
        ]);
    }

    public function followups(): void
    {
        $role = Auth::role();
        $crmId = $role === 'crm_executive' ? Auth::id() : null;

        $this->view('crm.followups', [
            'title' => 'Follow-ups',
            'followups' => Followup::dueToday($crmId),
        ]);
    }

    public function completeFollowup(string $id): void
    {
        $remarks = $this->input('remarks');
        $service = new FollowupService();
        $followup = Followup::find((int) $id);
        $service->complete((int) $id, $remarks, Auth::id());

        // Schedule the next follow-up automatically for an active relationship.
        if ($followup) {
            $service->scheduleNext((int) $followup['customer_id'], Auth::id());
        }

        $this->flash('success', 'Follow-up marked complete and next follow-up scheduled.');
        $this->redirect('/crm/followups');
    }

    public function rescheduleFollowup(string $id): void
    {
        $newDate = $this->input('followup_date');
        $remarks = $this->input('remarks');
        (new FollowupService())->reschedule((int) $id, $newDate, $remarks, Auth::id());

        $this->flash('success', 'Follow-up rescheduled.');
        $this->redirect('/crm/followups');
    }

    public function calls(): void
    {
        $calls = Customer::raw(
            "SELECT h.*, c.customer_name, c.company_name FROM customer_history h
             JOIN customers c ON c.id = h.customer_id
             WHERE h.event_type = 'call'
             ORDER BY h.created_at DESC LIMIT 100"
        );

        $customers = Customer::all('customer_name ASC');

        $this->view('crm.calls', [
            'title' => 'Call History',
            'calls' => $calls,
            'customers' => $customers,
        ]);
    }

    public function logCall(): void
    {
        $customerId = (int) $this->input('customer_id');
        $remarks = $this->input('remarks');
        $nextFollowupDate = $this->input('next_followup_date');

        if (!$customerId || !$remarks) {
            $this->flash('error', 'Customer and remarks are required.');
            $this->redirect('/crm/calls');
        }

        CustomerHistory::log($customerId, 'call', $remarks, Auth::id());

        if ($nextFollowupDate) {
            Followup::insert([
                'customer_id' => $customerId,
                'assigned_to' => Auth::id(),
                'followup_date' => $nextFollowupDate,
                'status' => 'pending',
                'channel' => 'call',
                'remarks' => 'Follow-up scheduled from call log',
                'created_by' => Auth::id(),
            ]);
        }

        $this->flash('success', 'Call logged successfully.');
        $this->redirect('/crm/calls');
    }
}
