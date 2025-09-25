<?php

namespace Eclipse\Frontend\Filament\Pages;

use Filament\Pages\Page;
use Filament\Panel;

class Home extends Page
{
    protected static ?int $navigationSort = -1;

    protected static string|\BackedEnum|null $navigationIcon = '';

    protected string $view = 'frontend-panel::filament.pages.home';

    public function getHeading(): string
    {
        return '';
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return '/';
    }
}
