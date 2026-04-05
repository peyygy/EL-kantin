<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends BaseController
{
    /**
     * Get all orders for authenticated user
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        $status = $request->query('status');

        $query = Order::where('user_id', $user->id);

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->with(['items.menu', 'canteen', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return $this->sendResponse($orders, 'Orders retrieved successfully');
    }

    /**
     * Get order detail
     */
    public function show($id): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        $order = Order::with(['items.menu', 'canteen', 'payment'])->find($id);

        if (!$order) {
            return $this->sendError('Order not found', [], 404);
        }

        // Siswa can only view their own orders
        if ($user->isSiswa() && $order->user_id !== $user->id) {
            return $this->sendError('Unauthorized', [], 403);
        }

        // Admin can only view orders from their canteen
        if ($user->isAdminKantin() && $order->canteen_id !== $user->canteen_id) {
            return $this->sendError('Unauthorized', [], 403);
        }

        return $this->sendResponse($order, 'Order detail retrieved');
    }

    /**
     * Create order (Siswa only)
     */
    public function store(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        if (!$user->isSiswa()) {
            return $this->sendError('Only students can create orders', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'canteen_id' => 'required|integer|exists:canteens,id',
            'scheduled_pickup_time' => 'required|date_format:Y-m-d H:i:s|after:now',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|integer|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.special_notes' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $orderedItems = [];

            // Validate stock availability
            foreach ($request->items as $item) {
                $menu = Menu::find($item['menu_id']);

                if (!$menu || !$menu->isAvailable()) {
                    DB::rollBack();
                    return $this->sendError('Menu not available', [], 400);
                }

                if ($menu->stock_available < $item['quantity']) {
                    DB::rollBack();
                    return $this->sendError("Stock untuk {$menu->name} tidak cukup", [], 400);
                }

                $itemSubtotal = $menu->price * $item['quantity'];
                $subtotal += $itemSubtotal;

                $orderedItems[] = [
                    'menu' => $menu,
                    'quantity' => $item['quantity'],
                    'menu_price' => $menu->price,
                    'subtotal' => $itemSubtotal,
                    'special_notes' => $item['special_notes'] ?? null,
                ];
            }

            $tax = $subtotal * 0.05; // 5% tax
            $totalPrice = $subtotal + $tax;

            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $user->id,
                'canteen_id' => $request->canteen_id,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total_price' => $totalPrice,
                'status' => 'pending',
                'scheduled_pickup_time' => $request->scheduled_pickup_time,
                'notes' => $request->notes,
            ]);

            // Create order items dan update stock
            foreach ($orderedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu']->id,
                    'menu_name' => $item['menu']->name,
                    'menu_price' => $item['menu_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                    'special_notes' => $item['special_notes'],
                ]);

                // Decrease stock
                $item['menu']->decreaseStock($item['quantity']);
            }

            DB::commit();

            return $this->sendResponse(
                $order->load(['items.menu', 'canteen']),
                'Order created successfully',
                201
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('Failed to create order', [$e->getMessage()], 500);
        }
    }

    /**
     * Cancel order (Siswa only)
     */
    public function cancel($id, Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        $order = Order::find($id);

        if (!$order) {
            return $this->sendError('Order not found', [], 404);
        }

        if ($order->user_id !== $user->id) {
            return $this->sendError('Unauthorized', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        if (!$order->canBeCancelled()) {
            return $this->sendError('Order cannot be cancelled at this status', [], 400);
        }

        try {
            $order->cancel($request->reason);

            return $this->sendResponse($order, 'Order cancelled successfully');
        } catch (\Exception $e) {
            return $this->sendError('Failed to cancel order', [$e->getMessage()], 500);
        }
    }

    /**
     * Get all orders for admin (Admin Kantin & Super Admin)
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        if (!$user->isAdminKantin() && !$user->isSuperAdmin()) {
            return $this->sendError('Unauthorized', [], 403);
        }

        $query = Order::with(['items.menu', 'user', 'canteen']);

        if ($user->isAdminKantin()) {
            $query->where('canteen_id', $user->canteen_id);
        }

        $status = $request->query('status');
        if ($status) {
            $query->where('status', $status);
        }

        $date = $request->query('date');
        if ($date) {
            $query->whereDate('scheduled_pickup_time', $date);
        }

        $orders = $query->orderBy('scheduled_pickup_time', 'asc')->paginate(20);

        return $this->sendResponse($orders, 'Admin orders retrieved');
    }

    /**
     * Update order status (Admin Kantin & Super Admin)
     */
    public function updateStatus($id, Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        $order = Order::find($id);

        if (!$order) {
            return $this->sendError('Order not found', [], 404);
        }

        if ($user->isAdminKantin() && $order->canteen_id !== $user->canteen_id) {
            return $this->sendError('Unauthorized', [], 403);
        }

        if (!$user->isAdminKantin() && !$user->isSuperAdmin()) {
            return $this->sendError('Unauthorized', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:confirmed,preparing,ready,completed',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        try {
            $status = $request->status;

            match ($status) {
                'confirmed' => $order->confirm(),
                'preparing' => $order->markAsPreparing(),
                'ready' => $order->markAsReady(),
                'completed' => $order->markAsCompleted(),
            };

            return $this->sendResponse($order, 'Order status updated successfully');
        } catch (\Exception $e) {
            return $this->sendError('Failed to update order', [$e->getMessage()], 500);
        }
    }
}
