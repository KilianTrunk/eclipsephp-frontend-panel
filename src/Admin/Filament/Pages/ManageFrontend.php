<?php

namespace Eclipse\Frontend\Admin\Filament\Pages;

use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Eclipse\Common\CommonPlugin;
use Eclipse\Frontend\Settings\FrontendSettings;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;

class ManageFrontend extends SettingsPage
{
    use HasPageShield;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static string $settings = FrontendSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User access')->schema([
                    Toggle::make('guest_access')
                        ->label('Enable guest access')
                        ->helperText('If enabled, users will not be required to login to access the frontend.'),
                    Toggle::make('enable_logins')
                        ->label('Enable user logins')
                        ->helperText('If enabled, users will be able to login and manage their user account.'),
                    Toggle::make('allow_registration')
                        ->label('Allow user registrations')
                        ->helperText('Allow new users to register on this site.'),
                ]),
            ]);
    }

    public static function getCluster(): ?string
    {
        return app(CommonPlugin::class)->getSettingsCluster();
    }

    public static function getNavigationLabel(): string
    {
        return 'Frontend';
    }

    public function getTitle(): string|Htmlable
    {
        return $this->getNavigationLabel();
    }
}
