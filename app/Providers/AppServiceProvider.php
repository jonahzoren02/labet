<?php

namespace App\Providers;

use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        TextInput::macro('strictNumeric', function () {
            /** @var TextInput $this */
            return $this
                ->numeric()
                ->extraInputAttributes([
                    'class' => '[appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none',
                    'x-on:keydown.up.prevent' => '',
                    'x-on:keydown.down.prevent' => '',
                    'x-on:wheel.prevent' => '$el.blur()',
                ]);
        });
    }
}
