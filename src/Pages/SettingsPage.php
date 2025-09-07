<?php

namespace Amzad78692\FilamentAppSettings\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Exceptions\Halt;

class SettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected string $view = 'filament-app-settings::pages.settings-page';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(setting('*'));
    }

    public function form($form)
    {
        return $form
            ->statePath('data')
            ->schema($this->schema());
    }

    public function schema(): array
    {
        return [];
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('Save'))
                ->action('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();
            setting($data);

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
}
