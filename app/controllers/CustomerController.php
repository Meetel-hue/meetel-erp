<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\CrmAssignment;
use App\Models\Customer;
use App\Models\CustomerHistory;
use App\Models\CustomerStatus;
use App\Models\Followup;
use App\Models\Order;
use App\Models\SalesAssignment;
use App\Models\SalesVisit;
use App\Models\User;

class CustomerController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q' => $this->input('q'),
            'status' => $this->input('status'),
            'flag' => $this->input('flag'),
            'customer_type' => $this->input('customer_type'),
            'city' => $this->input('city'),
            'sort' => $this->input('sort'),
            'dir' => $this->input('dir'),
        ];

        $role = Auth::role();
        $userId = Auth::id();
        if ($role === 'sales_executive') {
            $filters['sales_executive_id'] = $userId;
        } elseif ($role === 'crm_executive') {
            $filters['crm_executive_id'] = $userId;
        }

        $page = max(1, (int) $this->input('page', 1));
        $result = Customer::search($filters, $page, 20);

        $this->view('customers.index', [
            'title' => 'Customers',
            'customers' => $result['rows'],
            'total' => $result['total'],
            'page' => $result['page'],
            'perPage' => $result['per_page'],
            'filters' => $filters,
        ]);
    }

    public function create(): void
    {
        $this->view('customers.form', [
            'title' => 'Add Customer',
            'customer' => null,
            'assignment' => null,
        ]);
    }

    public function store(): void
    {
        $data = $this->validatedInput();
        if ($data === null) {
            return;
        }

        $data['created_by'] = Auth::id();
        $data['customer_code'] = $this->input('customer_code') ?: Customer::generateCustomerCode();
        $id = Customer::insert($data);

        CustomerHistory::log($id, 'created', 'Customer record created', Auth::id());

        $this->flash('success', 'Customer created successfully.');
        $this->redirect('/customers/' . $id);
    }

    public function show(string $id): void
    {
        $customer = Customer::withAssignment((int) $id);
        if (!$customer) {
            $this->flash('error', 'Customer not found.');
            $this->redirect('/customers');
        }

        $this->view('customers.show', [
            'title' => $customer['customer_name'],
            'customer' => $customer,
            'history' => CustomerHistory::forCustomer((int) $id),
            'statusLog' => CustomerStatus::forCustomer((int) $id),
            'followups' => Followup::forCustomer((int) $id),
            'visits' => SalesVisit::forCustomer((int) $id),
            'orders' => Order::forCustomer((int) $id),
        ]);
    }

    public function edit(string $id): void
    {
        $customer = Customer::find((int) $id);
        if (!$customer) {
            $this->flash('error', 'Customer not found.');
            $this->redirect('/customers');
        }

        $this->view('customers.form', [
            'title' => 'Edit Customer',
            'customer' => $customer,
        ]);
    }

    public function update(string $id): void
    {
        $customer = Customer::find((int) $id);
        if (!$customer) {
            $this->flash('error', 'Customer not found.');
            $this->redirect('/customers');
        }

        $data = $this->validatedInput();
        if ($data === null) {
            return;
        }

        Customer::update((int) $id, $data);
        CustomerHistory::log((int) $id, 'updated', 'Customer details updated', Auth::id());

        $this->flash('success', 'Customer updated successfully.');
        $this->redirect('/customers/' . $id);
    }

    public function destroy(string $id): void
    {
        Customer::delete((int) $id);
        $this->flash('success', 'Customer deleted.');
        $this->redirect('/customers');
    }

    public function assignForm(string $id): void
    {
        $customer = Customer::withAssignment((int) $id);
        if (!$customer) {
            $this->flash('error', 'Customer not found.');
            $this->redirect('/customers');
        }

        $this->view('customers.assign', [
            'title' => 'Assign Customer',
            'customer' => $customer,
            'salesExecutives' => User::salesExecutives(),
            'crmExecutives' => User::crmExecutives(),
            'salesHistory' => SalesAssignment::historyFor((int) $id),
            'crmHistory' => CrmAssignment::historyFor((int) $id),
        ]);
    }

    public function assign(string $id): void
    {
        $customerId = (int) $id;
        $customer = Customer::find($customerId);
        if (!$customer) {
            $this->flash('error', 'Customer not found.');
            $this->redirect('/customers');
        }

        $salesPrimary = $this->input('sales_primary_id') ?: null;
        $salesSecondary = $this->input('sales_secondary_id') ?: null;
        $salesSupport = $this->input('sales_support_id') ?: null;
        $crmPrimary = $this->input('crm_primary_id') ?: null;
        $crmSecondary = $this->input('crm_secondary_id') ?: null;
        $crmBackup = $this->input('crm_backup_id') ?: null;
        $reason = $this->input('reason') ?: null;

        SalesAssignment::reassign($customerId, [
            'primary_executive_id' => $salesPrimary,
            'secondary_executive_id' => $salesSecondary,
            'support_executive_id' => $salesSupport,
            'assigned_by' => Auth::id(),
            'reason' => $reason,
        ]);

        CrmAssignment::reassign($customerId, [
            'primary_executive_id' => $crmPrimary,
            'secondary_executive_id' => $crmSecondary,
            'backup_executive_id' => $crmBackup,
            'assigned_by' => Auth::id(),
            'reason' => $reason,
        ]);

        if ($customer['status'] === 'unassigned' && ($salesPrimary || $crmPrimary)) {
            Customer::update($customerId, ['status' => 'assigned']);
            CustomerStatus::log($customerId, 'unassigned', 'assigned', $customer['flag'], $customer['flag'], 'Assigned to executive(s)', Auth::id());
        }

        CustomerHistory::log($customerId, 'assigned_sales', 'Sales team assignment updated' . ($reason ? ": $reason" : ''), Auth::id());
        CustomerHistory::log($customerId, 'assigned_crm', 'CRM team assignment updated' . ($reason ? ": $reason" : ''), Auth::id());

        $this->flash('success', 'Customer assigned successfully.');
        $this->redirect('/customers/' . $id);
    }

    public function updateStatus(string $id): void
    {
        $customerId = (int) $id;
        $customer = Customer::find($customerId);
        if (!$customer) {
            $this->flash('error', 'Customer not found.');
            $this->redirect('/customers');
        }

        $newStatus = $this->input('status');
        if (!in_array($newStatus, Customer::STATUSES, true)) {
            $this->flash('error', 'Invalid status.');
            $this->redirect('/customers/' . $id);
        }

        $remarks = $this->input('remarks');
        Customer::update($customerId, ['status' => $newStatus]);
        CustomerStatus::log($customerId, $customer['status'], $newStatus, $customer['flag'], $customer['flag'], $remarks, Auth::id());
        CustomerHistory::log($customerId, 'status_change', "Status changed from {$customer['status']} to {$newStatus}" . ($remarks ? ": $remarks" : ''), Auth::id());

        $this->flash('success', 'Customer status updated.');
        $this->redirect('/customers/' . $id);
    }

    private function validatedInput(): ?array
    {
        $rules = Validator::make($_POST)
            ->required('customer_name', 'Customer name')
            ->required('customer_type', 'Customer type')
            ->in('customer_type', ['corporate', 'retail'])
            ->email('email');

        if ($rules->fails()) {
            $_SESSION['old'] = $_POST;
            $this->flash('error', implode(' ', $rules->errors()));
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/customers');
            return null;
        }

        return [
            'customer_type' => $this->input('customer_type'),
            'company_name' => $this->input('company_name') ?: null,
            'outlet_name' => $this->input('outlet_name') ?: null,
            'customer_name' => $this->input('customer_name'),
            'owner_name' => $this->input('owner_name') ?: null,
            'gst' => $this->input('gst') ?: null,
            'pan' => $this->input('pan') ?: null,
            'phone' => $this->input('phone') ?: null,
            'mobile' => $this->input('mobile') ?: null,
            'alternate_mobile' => $this->input('alternate_mobile') ?: null,
            'whatsapp' => $this->input('whatsapp') ?: null,
            'email' => $this->input('email') ?: null,
            'address' => $this->input('address') ?: null,
            'area' => $this->input('area') ?: null,
            'city' => $this->input('city') ?: null,
            'district' => $this->input('district') ?: null,
            'state' => $this->input('state') ?: null,
            'pincode' => $this->input('pincode') ?: null,
            'territory' => $this->input('territory') ?: null,
            'latitude' => $this->input('latitude') ?: null,
            'longitude' => $this->input('longitude') ?: null,
            'business_category' => $this->input('business_category') ?: null,
            'source' => $this->input('source') ?: null,
        ];
    }
}
