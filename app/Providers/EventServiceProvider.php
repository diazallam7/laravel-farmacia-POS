<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        \App\Events\ModelCreated::class => [
            \App\Listeners\LogModelCreated::class,
        ],
        \App\Events\ModelUpdated::class => [
            \App\Listeners\LogModelUpdated::class,
        ],
        \App\Events\ModelDeleted::class => [
            \App\Listeners\LogModelDeleted::class,
        ],
    ];

    public function boot()
    {
        parent::boot();
    }
}
