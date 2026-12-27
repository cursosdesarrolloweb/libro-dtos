<?php

namespace App\Providers;

use App\Support\FakeShipping;
use App\Support\FakeTejo;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->isLocal()) {
            FakeTejo::register();
            FakeShipping::register();
        }
    }
}
