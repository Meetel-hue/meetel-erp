<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function index(): void
    {
        $this->view('orders.index', [
            'title' => 'Orders',
            'orders' => Order::listWithCustomer(100),
        ]);
    }

    public function create(): void
    {
        $customerId = (int) $this->input('customer_id', 0);

        $this->view('orders.form', [
            'title' => 'New Order',
            'customers' => Customer::all('customer_name ASC'),
            'preselectedCustomerId' => $customerId,
        ]);
    }

    public function store(): void
    {
        $customerId = (int) $this->input('customer_id');
        $orderDate = $this->input('order_date') ?: date('Y-m-d');
        $remarks = $this->input('remarks');

        $itemNames = $_POST['item_name'] ?? [];
        $quantities = $_POST['quantity'] ?? [];
        $rates = $_POST['rate'] ?? [];

        $items = [];
        foreach ($itemNames as $i => $name) {
            if (trim((string) $name) === '') {
                continue;
            }
            $items[] = [
                'item_name' => $name,
                'quantity' => (float) ($quantities[$i] ?? 1),
                'rate' => (float) ($rates[$i] ?? 0),
            ];
        }

        if (!$customerId || empty($items)) {
            $this->flash('error', 'Please select a customer and add at least one item.');
            $this->redirect('/orders/create');
        }

        $service = new OrderService();
        $orderId = $service->placeOrder($customerId, $orderDate, $items, $remarks, Auth::id());

        $this->flash('success', 'Order placed successfully. Customer moved to Ordered / Gold and next follow-up scheduled.');
        $this->redirect('/orders/' . $orderId);
    }

    public function show(string $id): void
    {
        $order = Order::withCustomer((int) $id);
        if (!$order) {
            $this->flash('error', 'Order not found.');
            $this->redirect('/orders');
        }

        $this->view('orders.show', [
            'title' => $order['order_no'],
            'order' => $order,
            'items' => OrderItem::forOrder((int) $id),
        ]);
    }
}
