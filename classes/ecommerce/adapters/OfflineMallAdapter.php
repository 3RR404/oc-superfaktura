<?php

namespace Okle\SuperFaktura\Classes\Ecommerce\Adapters;

use OFFLINE\Mall\Classes\PaymentState\PaidState;
use OFFLINE\Mall\Models\Order;
use Okle\SuperFaktura\Classes\Ecommerce\Contracts\OrderAdapterInterface;

class OfflineMallAdapter implements OrderAdapterInterface
{
    public function find(int $id)
    {
        return Order::findOrFail($id);
    }

    public function isPaid($order): bool
    {
        return $order->payment_state === PaidState::class;
    }

    public function toInvoiceData($order): array
    {
        $isPaid = $this->isPaid($order);

        return [
            'customer' => $order->billing_address,
            'order_number' => $order->order_number,
            'order_type' => $isPaid ? 'regular' : 'order',
            'email' => $order->customer->user->email ?? null,
            'items' => $order->products,
            'order_paydate' => $order->paid_at ? $order->paid_at->format('Y-m-d') : null,
            'delivery' => $order->paid_at ? now()->format('Y-m-d h:i:s') : null,
            'order_paydate_type' => 'mail',
            'order_due_date' => now()->addDays(14)->format('Y-m-d'),
            'order_paid' => $isPaid,
        ];
    }
}
