<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CrmAssignment;
use App\Models\Followup;
use App\Models\FollowupHistory;
use App\Models\Notification;

/**
 * Auto follow-up date engine.
 * Next follow-up = last order date + (historical average order cycle - buffer days).
 * e.g. average cycle 30 days, buffer 5 days -> follow up after 25 days.
 */
class FollowupService
{
    public function __construct(
        private int $bufferDays = 5,
        private int $defaultCycleDays = 30
    ) {
    }

    public function scheduleNext(int $customerId, ?int $createdBy = null, string $channel = 'call'): int
    {
        $customer = Customer::find($customerId);
        $cycle = (int) ($customer['avg_order_cycle_days'] ?? $this->defaultCycleDays);
        $cycle = $cycle > 0 ? $cycle : $this->defaultCycleDays;

        $intervalDays = max(1, $cycle - $this->bufferDays);
        $baseDate = !empty($customer['last_order_date']) ? $customer['last_order_date'] : date('Y-m-d');
        $nextDate = date('Y-m-d', strtotime($baseDate . " +{$intervalDays} days"));

        $assignment = CrmAssignment::currentFor($customerId);
        $assignedTo = $assignment['primary_executive_id'] ?? null;

        $followupId = Followup::insert([
            'customer_id'   => $customerId,
            'assigned_to'   => $assignedTo,
            'followup_date' => $nextDate,
            'status'        => 'pending',
            'channel'       => $channel,
            'remarks'       => "Auto-generated (cycle {$cycle}d - {$this->bufferDays}d buffer)",
            'created_by'    => $createdBy,
        ]);

        FollowupHistory::log($followupId, $customerId, 'created', "Scheduled for $nextDate", $createdBy);

        if ($assignedTo) {
            Notification::notify($assignedTo, 'New follow-up scheduled', "Follow up with customer on $nextDate", 'followup', "/customers/$customerId");
        }

        return $followupId;
    }

    public function complete(int $followupId, ?string $remarks, ?int $actorId): void
    {
        $followup = Followup::find($followupId);
        Followup::update($followupId, ['status' => 'done', 'remarks' => $remarks]);
        FollowupHistory::log($followupId, (int) $followup['customer_id'], 'completed', $remarks, $actorId);
    }

    public function reschedule(int $followupId, string $newDate, ?string $remarks, ?int $actorId): void
    {
        $followup = Followup::find($followupId);
        Followup::update($followupId, ['status' => 'pending', 'followup_date' => $newDate, 'remarks' => $remarks]);
        FollowupHistory::log($followupId, (int) $followup['customer_id'], 'rescheduled', "Moved to $newDate. $remarks", $actorId);
    }

    /** Mark any pending follow-ups whose date has passed as missed. Intended for the daily cron job. */
    public function markOverdueAsMissed(): int
    {
        $overdue = Followup::raw("SELECT * FROM followups WHERE status = 'pending' AND followup_date < CURDATE()");
        foreach ($overdue as $f) {
            Followup::update((int) $f['id'], ['status' => 'missed']);
            FollowupHistory::log((int) $f['id'], (int) $f['customer_id'], 'missed', 'Follow-up date passed without action', null);
        }
        return count($overdue);
    }
}
