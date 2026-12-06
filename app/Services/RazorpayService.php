<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Refund;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Razorpay\Api\Api;

class RazorpayService
{
    public function isConfiguredForLiveGateway(): bool
    {
        if (app()->environment('testing')) {
            return false;
        }

        $key = (string) config('services.razorpay.key');
        $secret = (string) config('services.razorpay.secret');

        return $key !== '' && $secret !== '' && !str_starts_with($key, 'rzp_test_shopnova');
    }

    public function createGatewayOrder(Order $order): array
    {
        $amountPaise = (int) bcmul((string) $order->total, '100', 0);

        if ($this->isConfiguredForLiveGateway()) {
            $api = new Api(
                (string) config('services.razorpay.key'),
                (string) config('services.razorpay.secret')
            );
            $rzpOrder = $api->order->create([
                'receipt' => $order->order_number,
                'amount' => $amountPaise,
                'currency' => $order->currency ?: 'INR',
                'notes' => ['order_id' => $order->id],
            ]);

            $gatewayOrderId = $rzpOrder['id'];
        } else {
            $gatewayOrderId = 'order_rzp_'.Str::random(14);
        }

        $payment = Payment::updateOrCreate(
            ['order_id' => $order->id, 'gateway_order_id' => $gatewayOrderId],
            [
                'payment_method' => 'razorpay',
                'gateway' => 'razorpay',
                'amount' => $order->total,
                'currency' => $order->currency ?: 'INR',
                'status' => 'pending',
            ]
        );

        return [
            'gateway_order_id' => $gatewayOrderId,
            'amount_paise' => $amountPaise,
            'currency' => $order->currency ?: 'INR',
            'key' => (string) config('services.razorpay.key'),
            'payment' => $payment,
            'is_demo_mode' => !$this->isConfiguredForLiveGateway(),
        ];
    }

    public function verifySignature(string $gatewayOrderId, string $gatewayPaymentId, string $signature): bool
    {
        $secret = (string) config('services.razorpay.secret');
        if ($secret === '' || $gatewayOrderId === '' || $gatewayPaymentId === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $gatewayOrderId.'|'.$gatewayPaymentId, $secret);

        return hash_equals($expected, $signature);
    }

    public function verifyWebhookSignature(string $rawBody, string $signature): bool
    {
        $webhookSecret = (string) config('services.razorpay.webhook_secret');
        if ($webhookSecret === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $webhookSecret);

        return hash_equals($expected, $signature);
    }

    public function processCapturedPayment(
        Order $order,
        string $gatewayOrderId,
        string $gatewayPaymentId,
        ?string $signature = null,
        ?string $webhookEventId = null,
        array $payload = []
    ): Payment {
        return DB::transaction(function () use ($order, $gatewayOrderId, $gatewayPaymentId, $signature, $webhookEventId, $payload) {
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if ($webhookEventId) {
                $duplicateWebhook = Payment::where('webhook_event_id', $webhookEventId)->first();
                if ($duplicateWebhook) {
                    return $duplicateWebhook;
                }
            }

            $existingPaid = Payment::where('gateway_payment_id', $gatewayPaymentId)->first();
            if ($existingPaid && $existingPaid->status === 'paid') {
                return $existingPaid;
            }

            $payment = Payment::where('order_id', $lockedOrder->id)
                ->where('gateway_order_id', $gatewayOrderId)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                $payment = new Payment([
                    'order_id' => $lockedOrder->id,
                    'payment_method' => 'razorpay',
                    'gateway' => 'razorpay',
                    'gateway_order_id' => $gatewayOrderId,
                    'amount' => $lockedOrder->total,
                    'currency' => $lockedOrder->currency ?: 'INR',
                ]);
            }

            $payment->gateway_payment_id = $gatewayPaymentId;
            $payment->gateway_signature = $signature ?? $payment->gateway_signature;
            $payment->webhook_event_id = $webhookEventId ?? $payment->webhook_event_id;
            $payment->status = 'paid';
            $payment->payload = $payload ?: $payment->payload;
            $payment->paid_at = $payment->paid_at ?? now();
            $payment->save();

            if ($lockedOrder->payment_status !== 'paid') {
                $fromStatus = $lockedOrder->status;
                $lockedOrder->payment_status = 'paid';
                if ($lockedOrder->status === 'pending') {
                    $lockedOrder->status = 'confirmed';
                }
                $lockedOrder->save();

                OrderStatusHistory::create([
                    'order_id' => $lockedOrder->id,
                    'from_status' => $fromStatus,
                    'to_status' => $lockedOrder->status,
                    'comment' => "Razorpay payment verified ({$gatewayPaymentId}).",
                ]);

                if ($lockedOrder->user) {
                    $lockedOrder->user->notify(new OrderStatusUpdatedNotification(
                        $lockedOrder,
                        'Payment Confirmed',
                        "Your payment ({$gatewayPaymentId}) has been verified and your order is confirmed."
                    ));
                }
            }

            return $payment;
        });
    }

    public function markPaymentFailed(Order $order, string $gatewayOrderId, ?string $gatewayPaymentId = null, array $payload = []): void
    {
        DB::transaction(function () use ($order, $gatewayOrderId, $gatewayPaymentId, $payload) {
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
            if ($lockedOrder->payment_status === 'paid') {
                return;
            }

            $payment = Payment::where('order_id', $lockedOrder->id)
                ->where('gateway_order_id', $gatewayOrderId)
                ->first();

            if ($payment) {
                $payment->update([
                    'gateway_payment_id' => $gatewayPaymentId ?? $payment->gateway_payment_id,
                    'status' => 'failed',
                    'payload' => $payload ?: $payment->payload,
                ]);
            }

            $lockedOrder->update(['payment_status' => 'failed']);
        });
    }

    public function issueRefund(Order $order, string $amount, string $reason, ?int $adminId = null): Refund
    {
        return DB::transaction(function () use ($order, $amount, $reason, $adminId) {
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
            $payment = $lockedOrder->payments()->where('status', 'paid')->latest()->first();

            $gatewayRefundId = 'rfnd_'.Str::random(14);
            if ($payment && $payment->gateway_payment_id && $this->isConfiguredForLiveGateway()) {
                $api = new Api(
                    (string) config('services.razorpay.key'),
                    (string) config('services.razorpay.secret')
                );
                $rzpRefund = $api->payment->fetch($payment->gateway_payment_id)->refund([
                    'amount' => (int) bcmul($amount, '100', 0),
                    'notes' => ['reason' => $reason],
                ]);
                $gatewayRefundId = $rzpRefund['id'];
            }

            $refund = Refund::create([
                'order_id' => $lockedOrder->id,
                'payment_id' => $payment?->id,
                'refund_number' => 'REF-'.date('Y').'-'.strtoupper(Str::random(6)),
                'gateway_refund_id' => $gatewayRefundId,
                'amount' => $amount,
                'reason' => $reason,
                'status' => 'processed',
                'processed_by' => $adminId,
                'processed_at' => now(),
            ]);

            $fromStatus = $lockedOrder->status;
            $lockedOrder->update([
                'payment_status' => 'refunded',
                'status' => 'refunded',
            ]);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'from_status' => $fromStatus,
                'to_status' => 'refunded',
                'comment' => "Refund {$refund->refund_number} processed for ₹{$amount}. Reason: {$reason}",
                'changed_by' => $adminId,
            ]);

            if ($lockedOrder->user) {
                $lockedOrder->user->notify(new OrderStatusUpdatedNotification(
                    $lockedOrder,
                    'Refund Processed',
                    "Refund of ₹{$amount} ({$refund->refund_number}) has been processed."
                ));
            }

            return $refund;
        });
    }
}
