<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\SalesAssignment;
use App\Models\CustomerHistory;
use App\Models\CustomerStatus;
use App\Models\User;

/**
 * No-order rule: a customer with no order for N days (default 120) is
 * automatically moved to NOT ORDERING and handed to a Sales Executive for a
 * retention visit. Intended to run from the daily cron job.
 */
class NoOrderService
{
    public function __construct(private int $thresholdDays = 120)
    {
    }

    public function run(): int
    {
        $overdue = Customer::overdueForOrder($this->thresholdDays);
        $moved = 0;

        foreach ($overdue as $customer) {
            $this->moveToNotOrdering($customer);
            $moved++;
        }

        return $moved;
    }

    private function moveToNotOrdering(array $customer): void
    {
        $customerId = (int) $customer['id'];
        $oldStatus = $customer['status'];
        $oldFlag = $customer['flag'];

        Customer::update($customerId, ['status' => 'not_ordering', 'flag' => 'red']);
        CustomerStatus::log($customerId, $oldStatus, 'not_ordering', $oldFlag, 'red', "No order for {$this->thresholdDays}+ days", null);
        CustomerHistory::log($customerId, 'status_change', "Auto-moved to NOT ORDERING after {$this->thresholdDays}+ days without an order", null);

        $this->ensureSalesAssigned($customerId, $customer);
    }

    private function ensureSalesAssigned(int $customerId, array $customer): void
    {
        $assignment = SalesAssignment::currentFor($customerId);
        if (!empty($assignment['primary_executive_id'])) {
            return;
        }

        $salesExecutives = User::salesExecutives();
        if (empty($salesExecutives)) {
            return;
        }

        // Round-robin: pick the sales executive with the fewest current primary assignments.
        $loadMap = array_column(SalesAssignment::loadCounts(), 'c', 'primary_executive_id');

        $chosen = $salesExecutives[0];
        $lowest = PHP_INT_MAX;
        foreach ($salesExecutives as $exec) {
            $load = (int) ($loadMap[$exec['id']] ?? 0);
            if ($load < $lowest) {
                $lowest = $load;
                $chosen = $exec;
            }
        }

        SalesAssignment::reassign($customerId, [
            'primary_executive_id'   => $chosen['id'],
            'secondary_executive_id' => $assignment['secondary_executive_id'] ?? null,
            'support_executive_id'   => $assignment['support_executive_id'] ?? null,
            'assigned_by'            => null,
            'reason'                 => 'Auto-assigned for retention visit (120+ days no order)',
        ]);

        CustomerHistory::log($customerId, 'assigned_sales', "Auto-assigned Sales Executive for retention visit: {$chosen['name']}", null);
    }
}
