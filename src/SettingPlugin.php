<?php
namespace Amzad78692\FilamentAppSettings;

use Amzad78692\FilamentAppSettings\Pages\SettingsPage;
use Filament\Contracts\Plugin;
use Filament\Panel;

class SettingPlugin implements Plugin
{
    public static function make(): static
    {
        return new static();
    }

    public function getId(): string
    {
        return 'filament-app-settings';
    }

    public function register(Panel $panel): void
    {
        //
    }

    public function boot(Panel $panel): void
    {
        //
    }
}