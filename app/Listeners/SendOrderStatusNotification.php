<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Notifications\OrderUpdateNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderStatusNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public function handle(OrderStatusChanged $event): void
    {
        if (!in_array($event->toStatus, ['ready', 'out_for_delivery', 'delivered', 'completed', 'cancelled'], true)) {
            return;
        }

        $order = $event->order->loadMissing('user');

        if ($order->user && $order->user->email) {
            $order->user->notify(new OrderUpdateNotification($order, $event->toStatus));
        }
    }
}
