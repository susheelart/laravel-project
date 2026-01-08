<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    private function dummyOrders()
    {
        return [
            [
                'id' => 'ORD-1001',
                'customer' => 'Rahul Sharma',
                'total' => 2499,
                'currency' => 'INR',
                'status' => 'pending',
                'date' => '2025-01-10',
            ],
            [
                'id' => 'ORD-1002',
                'customer' => 'John Doe',
                'total' => 79,
                'currency' => 'USD',
                'status' => 'paid',
                'date' => '2025-01-11',
            ],
            [
                'id' => 'ORD-1003',
                'customer' => 'Emma Wilson',
                'total' => 120,
                'currency' => 'GBP',
                'status' => 'shipped',
                'date' => '2025-01-12',
            ],
        ];
    }

    public function index()
    {
        $orders = $this->dummyOrders();
        return view('admin.orders.index', compact('orders'));
    }

    public function edit($id)
    {
        $order = collect($this->dummyOrders())
            ->firstWhere('id', $id);

        abort_if(!$order, 404);

        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        // dummy update (no DB)
        return redirect()->route('orders.index')
            ->with('success', "Order {$id} updated (dummy)");
    }

    public function destroy($id)
    {
        // dummy delete
        return redirect()->route('orders.index')
            ->with('success', "Order {$id} deleted (dummy)");
    }
}
