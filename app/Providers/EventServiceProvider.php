<?php

namespace App\Providers;

use App\Events\OrderPlaced;
use App\Events\OrderStatusChanged;
use App\Listeners\SendOrderPlacedNotification;
use App\Listeners\SendOrderStatusNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [SendEmailVerificationNotification::class],
        OrderPlaced::class => [SendOrderPlacedNotification::class],
        OrderStatusChanged::class => [SendOrderStatusNotification::class],
    ];

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
