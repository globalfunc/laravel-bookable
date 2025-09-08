<?php

namespace Fibook;

use Fibook\Http\Livewire\BookableModal;
use Fibook\Http\Livewire\BookingPayment;
use Fibook\Http\Livewire\Calendar;
use Fibook\Http\Livewire\DaySlots;
use Fibook\Http\Livewire\FiBookable;
use Fibook\Http\Livewire\FibookWidget;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Illuminate\Database\Eloquent\Relations\Relation;

class FibookServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Config
        $this->publishes([
            __DIR__ . '/../config/fibook.php' => config_path('fibook.php'),
        ], 'fibook-config');

        // Migrations
        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations'),
        ], 'fibook-migrations');

        // Translations
        $this->publishes([
            __DIR__ . '/../resources/lang' => resource_path('lang/vendor/fibook'),
        ], 'fibook-translations');

        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'fibook');

        // Views
        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/fibook'),
        ], 'fibook-views');

        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'fibook');

        // Publish Livewire components (class + view)
        $this->publishes([
            __DIR__ . '/Http/Livewire/' => app_path('Http/Livewire/Fibook'),
        ], 'fibook-livewire');

        $this->publishes([
            __DIR__ . '/../resources/views/components/' => resource_path('views/livewire/fibook'),
        ], 'fibook-livewire-views');

        Relation::morphMap(config('fibook.bookable_entities'));

        Livewire::component('booking-wizard', FibookWidget::class);
        Livewire::component('calendar-step', FiBookable::class);
        Livewire::component('payment-step', BookingPayment::class);
        Livewire::component('calendar', Calendar::class);
        Livewire::component('day-slots', DaySlots::class);
        Livewire::component('bookable-modal', BookableModal::class);

    }

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/fibook.php', 'fibook'
        );
    }
}
