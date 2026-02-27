<?php

namespace App\Filament\Pages;

use App\Models\CompanySetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;

class CompanySettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Настройки компании';
    protected static ?string $title = 'Настройки компании';
    protected static string $view = 'filament.pages.company-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = CompanySetting::get();
        $this->form->fill([
            'company_name' => $settings->company_name,
            'bin' => $settings->bin,
            'address' => $settings->address,
            'phone' => $settings->phone,
            'email' => $settings->email,
            'instagram_url' => $settings->instagram_url,
            'tiktok_url' => $settings->tiktok_url,
            'whatsapp_url' => $settings->whatsapp_url,
            'map_iframe' => $settings->map_iframe,
            'admin_order_email' => $settings->admin_order_email,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Реквизиты')->schema([
                    Forms\Components\TextInput::make('company_name')->label('Название компании'),
                    Forms\Components\TextInput::make('bin')->label('БИН'),
                    Forms\Components\Textarea::make('address')->label('Адрес')->rows(2),
                    Forms\Components\TextInput::make('phone')->label('Телефон'),
                    Forms\Components\TextInput::make('email')->label('Email')->email(),
                ])->columns(1),
                Forms\Components\Section::make('Соцсети и контакты')->schema([
                    Forms\Components\TextInput::make('instagram_url')->label('Instagram URL')->url(),
                    Forms\Components\TextInput::make('tiktok_url')->label('TikTok URL')->url(),
                    Forms\Components\TextInput::make('whatsapp_url')->label('WhatsApp URL')->url(),
                ])->columns(1),
                Forms\Components\Section::make('Прочее')->schema([
                    Forms\Components\Textarea::make('map_iframe')->label('Код iframe карты')->rows(3)->helperText('Вставьте HTML код iframe карты (Google Maps и т.д.)'),
                    Forms\Components\TextInput::make('admin_order_email')->label('Email для уведомлений о заказах')->email(),
                ])->columns(1),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $settings = CompanySetting::first() ?? new CompanySetting;
        $settings->fill($data);
        $settings->save();
        $this->dispatch('saved');
    }
}
