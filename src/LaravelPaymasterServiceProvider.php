<?php

namespace Softartisan\LaravelPaymaster;

use Softartisan\LaravelPaymaster\Commands\LaravelPaymasterCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class LaravelPaymasterServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('laravel-paymaster')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_laravel_paymaster_table')
            ->hasCommand(LaravelPaymasterCommand::class);
    }
}
