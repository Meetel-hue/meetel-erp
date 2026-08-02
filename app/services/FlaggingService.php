<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerStatus;
use App\Models\CustomerHistory;

/**
 * Gold / Green / Blue / Red customer flagging.
 *
 * Gold  - regular orders, within their normal order cycle
 * Green - within 1x-1.5x cycle, needs CRM follow-up
 * Blue  - purchase frequency reduced (1.5x-3x cycle overdue)
 * Red   - critical retention risk (3x cycle overdue, or past the no-order threshold)
 *
 * Flags only ever downgrade automatically here; upgrading back to Gold happens
 * explicitly in OrderService when a new order is recorded.
 */
class FlaggingService
{
    public function __construct(private int $noOrderThresholdDays = 120)
    {
    }

    public function recalculate(array $customer, ?int $actorId = null): string
    {
        $cycle = (int) ($customer['avg_order_cycle_days'] ?? 30);
        $cycle = $cycle > 0 ? $cycle : 30;

        if (empty($customer['last_order_date'])) {
            return $customer['flag']; // no order history yet, leave as-is
        }

        $daysSinceOrder = (int) floor((time() - strtotime($customer['last_order_date'])) / 86400);

        $newFlag = match (true) {
            $daysSinceOrder >= $this->noOrderThresholdDays || $daysSinceOrder >= $cycle * 3 => 'red',
            $daysSinceOrder >= $cycle * 1.5 => 'blue',
            $daysSinceOrder >= $cycle => 'green',
            default => 'gold',
        };

        if ($newFlag !== $customer['flag']) {
            Customer::update((int) $customer['id'], ['flag' => $newFlag]);
            CustomerStatus::log((int) $customer['id'], $customer['status'], $customer['status'], $customer['flag'], $newFlag, 'Auto flag recalculation', $actorId);
            CustomerHistory::log((int) $customer['id'], 'status_change', "Flag downgraded from {$customer['flag']} to {$newFlag} ({$daysSinceOrder} days since last order, cycle {$cycle} days)", $actorId);
        }

        return $newFlag;
    }

    /** Run recalculation across every customer that has order history. Intended for the daily cron job. */
    public function recalculateAll(): int
    {
        $customers = Customer::raw('SELECT * FROM customers WHERE last_order_date IS NOT NULL');
        $changed = 0;
        foreach ($customers as $customer) {
            $before = $customer['flag'];
            $after = $this->recalculate($customer);
            if ($before !== $after) {
                $changed++;
            }
        }
        return $changed;
    }
}
