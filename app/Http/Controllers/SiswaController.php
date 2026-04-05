<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;

class SiswaController extends Controller
{
    /**
     * Siswa Dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        $recentOrders = Order::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('siswa.dashboard', [
            'recentOrders' => $recentOrders,
            'user' => $user
        ]);
    }

    /**
     * View available menus
     */
    public function menus()
    {
        $menus = Menu::where('status', 'active')->get();
        return view('siswa.menus.index', ['menus' => $menus]);
    }

    /**
     * View user orders
     */
    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['orderItems.menu', 'payment'])
            ->latest()
            ->paginate(15);

        return view('siswa.orders.index', ['orders' => $orders]);
    }

    /**
     * View balance
     */
    public function balance()
    {
        return view('siswa.balance.index');
    }

    /**
     * Store a new order
     */
    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|numeric|min:1|max:100',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:qris',
        ]);

        $user = Auth::user();

        try {
            DB::transaction(function () use ($validated, $user) {
                $menu = Menu::whereKey($validated['menu_id'])->lockForUpdate()->firstOrFail();

                if (!$menu->isAvailable()) {
                    throw new \RuntimeException('Menu sedang tidak tersedia.');
                }

                if ($menu->stock_available < (int) $validated['quantity']) {
                    throw new \RuntimeException('Stok menu tidak mencukupi.');
                }

                $subtotal = $menu->price * $validated['quantity'];
                $tax = 0;
                $total = $subtotal + $tax;

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id' => $user->id,
                    'canteen_id' => $menu->canteen_id,
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total_price' => $total,
                    'status' => 'pending',
                    'scheduled_pickup_time' => now()->addMinutes((int) ($menu->preparation_time ?? 10)),
                    'notes' => $validated['notes'] ?? null,
                ]);

                $order->items()->create([
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'menu_price' => $menu->price,
                    'quantity' => (int) $validated['quantity'],
                    'subtotal' => $subtotal,
                    'special_notes' => $validated['notes'] ?? null,
                ]);

                Payment::create([
                    'payment_number' => Payment::generatePaymentNumber(),
                    'order_id' => $order->id,
                    'user_id' => $user->id,
                    'amount' => $total,
                    'payment_method' => 'qris',
                    'status' => 'pending',
                    'reference_code' => 'QRIS-' . now()->format('YmdHis') . '-' . strtoupper(substr((string) $order->id, -4)),
                    'payment_details' => [
                        'channel' => 'e_wallet',
                        'provider' => 'qris',
                        'qr_image' => url('/qris/gye-store-qris.png'),
                        'note' => 'Aktifkan dan selesaikan pembayaran melalui aplikasi e-wallet pihak ketiga.',
                    ],
                ]);

                $menu->decreaseStock((int) $validated['quantity']);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pesanan berhasil dibuat.');
    }

    /**
     * Cancel order
     */
    public function cancelOrder(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk membatalkan pesanan ini.');
        }

        if (!$order->canBeCancelled()) {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            $lockedOrder = Order::with('items.menu')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            foreach ($lockedOrder->items as $item) {
                if ($item->menu) {
                    $item->menu->increaseStock((int) $item->quantity);
                }
            }

            $lockedOrder->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => 'Dibatalkan oleh siswa',
            ]);

            if ($lockedOrder->payment && $lockedOrder->payment->status === 'pending') {
                $lockedOrder->payment->update([
                    'status' => 'failed',
                ]);
            }
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
