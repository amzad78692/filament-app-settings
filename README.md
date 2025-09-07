# # Filament App Settings with Multilingual Support

A Filament plugin for managing application settings with built-in multilingual support using the spatie/laravel-translatable package.

## Features

-   🔥 Easy-to-use Filament page for app settings
-   🌍 Full multilingual support
-   🎨 Beautiful tabbed interface for different languages
-   📧 Specialized components for different field types (text, email, tel, file upload)
-   🔧 Helper classes for retrieving translatable settings
-   🎯 Blade directives for easy view integration

## Installation

1. The package is already included in your project

2. Make sure you have the required dependencies:

    ```bash
    composer require lara-zeus/spatie-translatable
    composer require outerweb/settings
    ```

3. Configure your supported locales in `config/app.php`:
    ```php
    'supported_locales' => [
        'en',
        'ar',
        // Add more locales as needed
    ],
    ```

## Usage

### Creating Settings Pages

Extend the `SettingsPage` class and use the `TranslatableComponents` for multilingual fields:

```php
<?php

namespace App\Filament\Pages;

use Amzad78692\FilamentAppSettings\Pages\SettingsPage;
use Amzad78692\FilamentAppSettings\Components\TranslatableComponents;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

class Setting extends SettingsPage
{
    public function getFormSchema(): array
    {
        return [
            Tabs::make('Settings')
                ->schema([
                    Tab::make('General')
                        ->schema([
                            TranslatableComponents::textInput(
                                'general.website_name',
                                __('Website name')
                            ),
                            TranslatableComponents::fileUpload(
                                'general.logo',
                                __('Logo'),
                                'settings'
                            ),
                        ]),
                    Tab::make('Contact')
                        ->schema([
                            TranslatableComponents::emailInput(
                                'contact.email',
                                __('Email')
                            ),
                            TranslatableComponents::telInput(
                                'contact.mobile',
                                __('Mobile')
                            ),
                        ]),
                ]),
        ];
    }
}
```

### Available Translatable Components

#### Text Input

```php
TranslatableComponents::textInput('key', 'Label')
```

#### Email Input

```php
TranslatableComponents::emailInput('contact.email', 'Email')
```

#### Tel Input

```php
TranslatableComponents::telInput('contact.phone', 'Phone', '/^[+]*[(]{0,1}[0-9]{1,4}[)]{0,1}[-\s\.\/0-9]*$/')
```

#### File Upload

```php
TranslatableComponents::fileUpload('general.logo', 'Logo', 'settings')
```

### Retrieving Settings in PHP

#### Using the Helper Class

```php
use Amzad78692\FilamentAppSettings\Helpers\TranslatableSetting;

// Get setting for current locale
$websiteName = TranslatableSetting::get('general.website_name');

// Get setting for specific locale
$websiteNameAr = TranslatableSetting::get('general.website_name', 'ar');

// Get setting with default value
$email = TranslatableSetting::get('contact.email', null, 'default@example.com');

// Get all values for a key
$allWebsiteNames = TranslatableSetting::getAll('general.website_name');
// Returns: ['en' => 'My Website', 'ar' => 'موقعي']
```

#### Setting Values Programmatically

```php
// Set values for multiple locales
TranslatableSetting::set('general.website_name', [
    'en' => 'My Website',
    'ar' => 'موقعي'
]);

// Set value for specific locale
TranslatableSetting::setForLocale('general.website_name', 'My Website', 'en');
```

### Using in Blade Views

#### Blade Directives

```blade
{{-- Get setting for current locale --}}
@tsetting('general.website_name')

{{-- Get setting for current locale with default --}}
@tsetting('general.website_name', null, 'Default Website')

{{-- Get setting for specific locale --}}
@tsetting('general.website_name', 'ar')
```

#### Helper Functions in Views

```blade
{{-- Using the helper class --}}
{{ TranslatableSetting::get('general.website_name') }}

{{-- Display all available translations --}}
@php $names = TranslatableSetting::getAll('general.website_name') @endphp
@foreach($names as $locale => $name)
    <p>{{ $locale }}: {{ $name }}</p>
@endforeach
```

### Configuration

The plugin automatically reads your locale configuration from:

-   `config('app.supported_locales')` - Array of supported locales
-   `config('app.locale')` - Default locale
-   `config('app.fallback_locale')` - Fallback locale

### How It Works

1. **Storage**: Settings are stored as `key.locale` format (e.g., `general.website_name.en`, `general.website_name.ar`)
2. **Retrieval**: When retrieving, the helper first looks for the current locale, then falls back to the default locale if not found
3. **Form Handling**: The settings page automatically flattens and expands the data structure for proper storage and retrieval

### Benefits Over Manual Approach

-   **No more duplicate fields**: Instead of `website_name.en` and `website_name.ar`, just use `TranslatableComponents::textInput('website_name')`
-   **Automatic locale handling**: The plugin automatically creates tabs for each supported locale
-   **Fallback support**: If a value doesn't exist for the current locale, it falls back to the default locale
-   **Type safety**: Specialized components for different field types
-   **Easy maintenance**: Adding new locales just requires updating the config

## Migration from Manual Approach

If you have existing settings like:

```php
TextInput::make('general.website_name.en'),
TextInput::make('general.website_name.ar'),
```

Replace them with:

```php
TranslatableComponents::textInput('general.website_name', __('Website name')),
```

The data structure remains the same, so no data migration is needed!

A Filament package that provides a customizable settings page for your Laravel application using the `outerweb/settings` package.

## Installation

1. First, install the plugin:

```bash
composer require amzad78692/filament-app-settings
php artisan settings:install
```

2. Register the plugin in your Filament panel:

```php
// In your Filament panel provider (e.g., app/Providers/Filament/AdminPanelProvider.php)
use Amzad78692\FilamentAppSettings\SettingPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ... other configuration
        ->plugin(SettingPlugin::make());
}
```

## Usage

### Basic Usage

Once installed and registered, a "Settings" page will appear in your Filament navigation. Initially, this page will be blank and show instructions for customization.

### Publishing and Customizing

To customize the settings page with your own fields, publish the page class:

```bash
php artisan vendor:publish --tag=filament-app-settings-pages
```

This will create:

-   `app/Filament/Pages/SettingsPage.php` - The customizable settings page
-   `resources/views/filament/pages/settings-page.blade.php` - The view file

After publishing, you can edit the `SettingsPage.php` file to add your own form fields and settings.

### Example Customization

The published settings page includes example fields like:

-   Application Name
-   Application Description
-   Application URL
-   Contact Email
-   Contact Phone
-   Social Media URLs

You can modify the `getFormSchema()` method to add, remove, or change these fields according to your needs.

### Available Settings

All settings are stored using the `outerweb/settings` package. You can retrieve settings in your application using:

```php
// Get a setting value
$appName = setting('app_name');

// Set a setting value
setting(['app_name' => 'My Application']);
```

## Customization

### Adding Custom Fields

Edit the published `SettingsPage.php` file and modify the `getFormSchema()` method:

```php
protected function getFormSchema(): array
{
    return [
        Forms\Components\Section::make('Custom Settings')
            ->schema([
                Forms\Components\TextInput::make('custom_field')
                    ->label('Custom Field')
                    ->required(),
                // Add more fields here
            ]),
    ];
}
```

Don't forget to add the field key to the `getSettingKeys()` method:

```php
protected function getSettingKeys(): array
{
    return [
        'custom_field',
        // Add other setting keys here
    ];
}
```

### Customizing Navigation

You can customize the navigation label, icon, and group by modifying the static properties in the published page:

```php
protected static ?string $navigationLabel = 'My Settings';
protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';
protected static ?string $navigationGroup = 'Configuration';
```

### Access Control

Control who can access the settings page by modifying the `canAccess()` method:

```php
public static function canAccess(): bool
{
    return auth()->user()->can('manage_settings');
}
```

## Requirements

-   PHP 8.1+
-   Laravel 10+
-   Filament 3.0+
-   outerweb/settings package

## License

MIT License
