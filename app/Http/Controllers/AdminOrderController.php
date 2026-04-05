<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class AdminOrderController extends Controller
{
    /**
     * Display a listing of orders
     */
    public function index()
    {
        $orders = Order::where('canteen_id', Auth::user()->canteen_id)
            ->with('user')
            ->latest()
            ->paginate(20);
        
        return view('admin.orders.index', ['orders' => $orders]);
    }

    /**
     * Display the specified order
     */
    public function show(Order $order)
    {
        if ($order->canteen_id !== Auth::user()->canteen_id) {
            abort(403);
        }

        $order->load('user', 'items.menu');
        return view('admin.orders.show', ['order' => $order]);
    }

    /**
     * Update order status
     */
    public function update(Request $request, Order $order)
    {
        if ($order->canteen_id !== Auth::user()->canteen_id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,completed,cancelled',
        ]);

        $payload = ['status' => $validated['status']];
        if ($validated['status'] === 'confirmed') {
            $payload['confirmed_at'] = now();
        }
        if ($validated['status'] === 'preparing') {
            $payload['preparing_at'] = now();
        }
        if ($validated['status'] === 'ready') {
            $payload['ready_at'] = now();
        }
        if ($validated['status'] === 'completed') {
            $payload['completed_at'] = now();
        }
        if ($validated['status'] === 'cancelled') {
            $payload['cancelled_at'] = now();
            $payload['cancellation_reason'] = 'Dibatalkan oleh admin kantin';
        }

        $order->update($payload);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
