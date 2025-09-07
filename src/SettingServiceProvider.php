<?php
namespace Amzad78692\FilamentAppSettings;

use Amzad78692\FilamentAppSettings\Helpers\TranslatableSetting;
use Illuminate\Support\Facades\Blade;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class SettingServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-app-settings');
    }

    public function packageRegistered(): void
    {
        // Register views manually to ensure proper path
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'filament-app-settings');
    }
}