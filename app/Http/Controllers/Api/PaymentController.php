<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Payment;
use App\Models\Order;
use App\Models\UserBalance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PaymentController extends BaseController
{
    /**
     * Get user's payment history
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        $payments = Payment::where('user_id', $user->id)
            ->with(['order', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return $this->sendResponse($payments, 'Payment history retrieved');
    }

    /**
     * Get payment detail
     */
    public function show($id): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        $payment = Payment::with(['order', 'user'])->find($id);

        if (!$payment) {
            return $this->sendError('Payment not found', [], 404);
        }

        if ($payment->user_id !== $user->id && !$user->isAdminKantin() && !$user->isSuperAdmin()) {
            return $this->sendError('Unauthorized', [], 403);
        }

        return $this->sendResponse($payment, 'Payment detail retrieved');
    }

    /**
     * Process payment with digital balance
     */
    public function payWithBalance(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        if (!$user->isSiswa()) {
            return $this->sendError('Only students can make payments', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        try {
            DB::beginTransaction();

            $order = Order::find($request->order_id);

            if (!$order) {
                DB::rollBack();
                return $this->sendError('Order not found', [], 404);
            }

            if ($order->user_id !== $user->id) {
                DB::rollBack();
                return $this->sendError('Unauthorized', [], 403);
            }

            if ($order->status !== 'pending') {
                DB::rollBack();
                return $this->sendError('Order already processed', [], 400);
            }

            // Check if payment already exists
            if ($order->payment) {
                DB::rollBack();
                return $this->sendError('Payment already processed for this order', [], 400);
            }

            $userBalance = UserBalance::where('user_id', $user->id)->first();

            if (!$userBalance || $userBalance->balance < $order->total_price) {
                DB::rollBack();
                return $this->sendError('Insufficient balance', [], 400);
            }

            // Debit user balance
            $userBalance->debit($order->total_price, $order->id, 'order');

            // Create payment record
            $payment = Payment::create([
                'payment_number' => Payment::generatePaymentNumber(),
                'order_id' => $order->id,
                'user_id' => $user->id,
                'amount' => $order->total_price,
                'payment_method' => 'digital_balance',
                'status' => 'completed',
                'paid_at' => now(),
            ]);

            DB::commit();

            return $this->sendResponse(
                $payment->load('order'),
                'Payment processed successfully',
                201
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('Payment process failed', [$e->getMessage()], 500);
        }
    }

    /**
     * Process payment with QRIS (Simulasi)
     */
    public function payWithQris(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        if (!$user->isSiswa()) {
            return $this->sendError('Only students can make payments', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        try {
            $order = Order::find($request->order_id);

            if (!$order) {
                return $this->sendError('Order not found', [], 404);
            }

            if ($order->user_id !== $user->id) {
                return $this->sendError('Unauthorized', [], 403);
            }

            if ($order->status !== 'pending') {
                return $this->sendError('Order already processed', [], 400);
            }

            // Create payment record with pending status
            $payment = Payment::create([
                'payment_number' => Payment::generatePaymentNumber(),
                'order_id' => $order->id,
                'user_id' => $user->id,
                'amount' => $order->total_price,
                'payment_method' => 'qris',
                'status' => 'pending',
                'reference_code' => 'QRIS-' . uniqid(),
            ]);

            // Return mock QRIS data
            return $this->sendResponse([
                'payment' => $payment->load('order'),
                'qris_data' => [
                    'reference_code' => $payment->reference_code,
                    'amount' => $order->total_price,
                    'qr_image' => url('/qris/gye-store-qris.png'),
                    'merchant_name' => $order->canteen->name,
                    'merchant_city' => 'Ciamis',
                ],
            ], 'QRIS created successfully', 201);
        } catch (\Exception $e) {
            return $this->sendError('Failed to create QRIS', [$e->getMessage()], 500);
        }
    }

    /**
     * Confirm QRIS payment (Simulasi)
     */
    public function confirmQrisPayment($paymentId): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        $payment = Payment::find($paymentId);

        if (!$payment) {
            return $this->sendError('Payment not found', [], 404);
        }

        if ($payment->user_id !== $user->id) {
            return $this->sendError('Unauthorized', [], 403);
        }

        if ($payment->payment_method !== 'qris' || $payment->status !== 'pending') {
            return $this->sendError('Invalid payment', [], 400);
        }

        try {
            $payment->markAsCompleted();

            return $this->sendResponse(
                $payment->load('order'),
                'QRIS payment confirmed successfully'
            );
        } catch (\Exception $e) {
            return $this->sendError('Failed to confirm payment', [$e->getMessage()], 500);
        }
    }

    /**
     * Pay with cash (Deferred payment)
     */
    public function payWithCash(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        if (!$user->isSiswa()) {
            return $this->sendError('Only students can make payments', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        try {
            $order = Order::find($request->order_id);

            if (!$order) {
                return $this->sendError('Order not found', [], 404);
            }

            if ($order->user_id !== $user->id) {
                return $this->sendError('Unauthorized', [], 403);
            }

            // Create payment record
            $payment = Payment::create([
                'payment_number' => Payment::generatePaymentNumber(),
                'order_id' => $order->id,
                'user_id' => $user->id,
                'amount' => $order->total_price,
                'payment_method' => 'cash',
                'status' => 'completed', // Assume cash payment successful
                'paid_at' => now(),
            ]);

            return $this->sendResponse(
                $payment->load('order'),
                'Cash payment registered successfully',
                201
            );
        } catch (\Exception $e) {
            return $this->sendError('Failed to register cash payment', [$e->getMessage()], 500);
        }
    }
}
