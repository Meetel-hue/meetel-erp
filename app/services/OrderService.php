<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Customer;
use App\Models\CrmAssignment;
use App\Models\CustomerHistory;
use App\Models\CustomerStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;

/**
 * Order flow: new order -> customer moves to "New Orders" (ordered/gold) ->
 * CRM executive auto-assigned if missing -> next follow-up date generated.
 */
class OrderService
{
    public function __construct(
        private FollowupService $followupService = new FollowupService(),
        private FlaggingService $flaggingService = new FlaggingService()
    ) {
    }

    public function placeOrder(int $customerId, string $orderDate, array $items, ?string $remarks, ?int $createdBy): int
    {
        $db = Database::connection();
        $db->beginTransaction();

        try {
            $total = array_reduce($items, fn($sum, $item) => $sum + ($item['quantity'] * $item['rate']), 0.0);

            $orderId = Order::insert([
                'order_no'     => Order::generateOrderNo(),
                'customer_id'  => $customerId,
                'order_date'   => $orderDate,
                'total_amount' => $total,
                'status'       => 'confirmed',
                'remarks'      => $remarks,
                'created_by'   => $createdBy,
            ]);

            foreach ($items as $item) {
                OrderItem::insert([
                    'order_id'   => $orderId,
                    'item_name'  => $item['item_name'],
                    'quantity'   => $item['quantity'],
                    'rate'       => $item['rate'],
                    'amount'     => $item['quantity'] * $item['rate'],
                ]);
            }

            $this->onOrderReceived($customerId, $orderDate, $createdBy);

            $db->commit();
            return $orderId;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    private function onOrderReceived(int $customerId, string $orderDate, ?int $actorId): void
    {
        $customer = Customer::find($customerId);
        $newCycle = $this->recalculateAvgCycle($customerId, $customer['last_order_date'] ?? null, $orderDate, (int) ($customer['avg_order_cycle_days'] ?? 0));

        $oldStatus = $customer['status'];
        $oldFlag = $customer['flag'];

        Customer::update($customerId, [
            'status' => 'ordered',
            'flag' => 'gold',
            'last_order_date' => $orderDate,
            'avg_order_cycle_days' => $newCycle,
        ]);

        CustomerStatus::log($customerId, $oldStatus, 'ordered', $oldFlag, 'gold', 'New order received', $actorId);
        CustomerHistory::log($customerId, 'order', 'Order received, customer moved to Ordered / Gold', $actorId);

        $this->ensureCrmAssigned($customerId, $actorId);
        $this->followupService->scheduleNext($customerId, $actorId);
    }

    private function recalculateAvgCycle(int $customerId, ?string $previousOrderDate, string $newOrderDate, int $existingAvg): int
    {
        if (empty($previousOrderDate)) {
            return $existingAvg > 0 ? $existingAvg : 30;
        }

        $gapDays = (int) round((strtotime($newOrderDate) - strtotime($previousOrderDate)) / 86400);
        if ($gapDays <= 0) {
            return $existingAvg > 0 ? $existingAvg : 30;
        }

        // Simple moving average against the previously known cycle.
        return $existingAvg > 0 ? (int) round(($existingAvg + $gapDays) / 2) : $gapDays;
    }

    private function ensureCrmAssigned(int $customerId, ?int $actorId): void
    {
        $assignment = CrmAssignment::currentFor($customerId);
        if (!empty($assignment['primary_executive_id'])) {
            return;
        }

        $crmExecutives = User::crmExecutives();
        if (empty($crmExecutives)) {
            return;
        }

        // Simple round-robin: pick the CRM exec with the fewest current primary assignments.
        $loadMap = array_column(CrmAssignment::loadCounts(), 'c', 'primary_executive_id');

        $chosen = $crmExecutives[0];
        $lowest = PHP_INT_MAX;
        foreach ($crmExecutives as $exec) {
            $load = (int) ($loadMap[$exec['id']] ?? 0);
            if ($load < $lowest) {
                $lowest = $load;
                $chosen = $exec;
            }
        }

        CrmAssignment::reassign($customerId, [
            'primary_executive_id'   => $chosen['id'],
            'secondary_executive_id' => $assignment['secondary_executive_id'] ?? null,
            'backup_executive_id'    => $assignment['backup_executive_id'] ?? null,
            'assigned_by'            => $actorId,
            'reason'                 => 'Auto-assigned from new order',
        ]);

        CustomerHistory::log($customerId, 'assigned_crm', "Auto-assigned CRM executive: {$chosen['name']}", $actorId);
    }
}
