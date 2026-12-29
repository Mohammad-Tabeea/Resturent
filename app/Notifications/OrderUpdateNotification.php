<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderUpdateNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Order $order,
        private readonly string $status
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $labels = [
            'received' => 'We have received your order.',
            'ready' => 'Your order is ready.',
            'out_for_delivery' => 'Your order is on its way.',
            'delivered' => 'Your order has been delivered.',
            'completed' => 'Your order is complete.',
            'cancelled' => 'Your order has been cancelled.',
        ];

        return (new MailMessage())
            ->subject('Order update: ' . $this->order->order_number)
            ->greeting('Hello ' . ($notifiable->name ?: 'there') . ',')
            ->line($labels[$this->status] ?? 'Your order status has been updated.')
            ->line('Order number: ' . $this->order->order_number)
            ->line('Current status: ' . str_replace('_', ' ', ucfirst($this->status)));
    }
}
