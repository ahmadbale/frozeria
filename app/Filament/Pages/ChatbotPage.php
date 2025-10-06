<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
class ChatbotPage extends Page
{
      protected static string|BackedEnum|null $navigationIcon = Heroicon::ChatBubbleBottomCenter;

    protected static ?string $navigationLabel = 'AI Chatbot';

    protected static ?string $title = 'AI Chatbot Assistant';

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return null;
    }

    protected function getViewData(): array
    {
        return [];
    }

    public function getView(): string
    {
        return 'filament.pages.chatbot-page';
    }
}
