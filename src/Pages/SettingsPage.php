<?php

namespace Amzad78692\FilamentAppSettings\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Exceptions\Halt;
use UnitEnum;

class SettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected string $view = 'filament-app-settings::pages.settings-page';

    protected static ?string $title = null;

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('Settings');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Settings');
    }

    public function mount(): void
    {
        $this->form->fill($this->prepareSettingsData());
        self::$title = __('App Settings');
    }

    /**
     * Prepare settings data for form filling
     */
    protected function prepareSettingsData(): array
    {
        $settings = setting('*');

        // Transform flat settings into nested array for translatable fields
        $transformedSettings = [];

        foreach ($settings as $key => $value) {
            // Handle nested keys like 'general.website_name.en'
            $keys = explode('.', $key);
            $current = &$transformedSettings;

            foreach ($keys as $k) {
                if (!isset($current[$k])) {
                    $current[$k] = [];
                }
                $current = &$current[$k];
            }
            $current = $value;
        }

        return $transformedSettings;
    }

    public function form($form)
    {
        return $form
            ->statePath('data')
            ->schema($this->getFormSchema());
    }

    public function getFormSchema(): array
    {
        return [];
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->action('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();
            $flattenedData = $this->flattenArray($data);
            setting($flattenedData);

            Notification::make()
                ->title(__('Settings saved successfully'))
                ->success()
                ->send();
        } catch (Halt $exception) {
            Notification::make()
                ->title(__('Error saving settings'))
                ->body($exception->getMessage())
                ->danger()
                ->send();
        }
    }

    /**
     * Flatten nested array for settings storage
     */
    protected function flattenArray(array $array, string $prefix = ''): array
    {
        $result = [];

        foreach ($array as $key => $value) {
            $newKey = $prefix === '' ? $key : $prefix . '.' . $key;

            if (is_array($value)) {
                $result = array_merge($result, $this->flattenArray($value, $newKey));
            } else {
                $result[$newKey] = $value;
            }
        }

        return $result;
    }
}
