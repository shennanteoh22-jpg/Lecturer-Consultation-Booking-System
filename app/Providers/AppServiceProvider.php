<?php

namespace App\Providers;

use App\Adapters\AvailabilityApiAdapter;
use App\Contracts\AvailabilityProviderInterface;
use App\Models\AvailabilitySlot;
use App\Observers\AvailabilitySlotObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            AvailabilityProviderInterface::class,
            AvailabilityApiAdapter::class
        );
    }

    public function boot(): void
    {
        AvailabilitySlot::observe(AvailabilitySlotObserver::class);
    }
}