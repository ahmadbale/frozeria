<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class PanduanSistem extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-book-open';
    
    protected static ?string $navigationLabel = 'Panduan Sistem';
    
    protected static ?string $title = 'Panduan Penggunaan Sistem';

    protected static string | \UnitEnum | null $navigationGroup = 'Bantuan';
    
    protected static ?int $navigationSort = 100;

    protected string $view = 'filament.pages.panduan-sistem';
}
