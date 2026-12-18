<?php

namespace App\Providers;

use App\Support\LegacyAwareHasher;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Accept old Gnuboard password hashes and upgrade them to bcrypt on login.
        Hash::extend('legacy-bcrypt', fn ($app) => new LegacyAwareHasher($app['config']->get('hashing.bcrypt', [])));
        config(['hashing.driver' => 'legacy-bcrypt']);
        Hash::forgetDrivers();
    }
}
