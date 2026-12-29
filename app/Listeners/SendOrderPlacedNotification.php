<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Notifications\OrderUpdateNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderPlacedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public function handle(OrderPlaced $event): void
    {
        $order = $event->order->loadMissing('user');

        if ($order->user && $order->user->email) {
            $order->user->notify(new OrderUpdateNotification($order, 'received'));
        }
    }
}
