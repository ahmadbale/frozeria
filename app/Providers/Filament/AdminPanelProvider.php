<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->brandLogo(asset('images/logo.png'))
            ->brandLogoHeight('2rem')
            ->favicon(asset('images/logo.png'))
            ->id('admin')
            ->path('admin')
            ->login()
            ->topNavigation()
            ->darkMode(false, false)
            ->colors([
                'primary' => Color::Purple,
            ])
            ->renderHook('panels::body.start', fn() => <<<HTML
                <style>
                    :root {
                        --modern-bg-start: #f7f5fb;
                        --modern-bg-end: #ffffff;
                        --modern-card: #ffffff;
                        --modern-border: rgba(148, 163, 184, 0.28);
                        --modern-shadow: 0 20px 40px rgba(30, 41, 59, 0.12);
                        --modern-soft-shadow: 0 12px 24px rgba(30, 41, 59, 0.08);
                        --modern-radius: 18px;
                        --modern-text: #1f2937;
                        --modern-muted: #64748b;
                        --modern-accent: #875a7b;
                        --modern-accent-soft: rgba(135, 90, 123, 0.12);
                    }

                    body, .fi-body {
                        background: radial-gradient(circle at top, rgba(135, 90, 123, 0.12), transparent 55%),
                            linear-gradient(140deg, var(--modern-bg-start), var(--modern-bg-end)) !important;
                        color: var(--modern-text);
                    }

                    .fi-topbar {
                        background: rgba(255, 255, 255, 0.92) !important;
                        backdrop-filter: blur(8px);
                        border-bottom: 1px solid var(--modern-border);
                    }

                    .fi-sidebar {
                        background: linear-gradient(180deg, #ffffff 0%, #f3eef6 100%) !important;
                        border-right: 1px solid var(--modern-border);
                        box-shadow: var(--modern-soft-shadow);
                    }

                    .fi-sidebar-nav {
                        padding: 0.75rem 0.75rem 1.5rem;
                    }

                    .fi-sidebar-nav .fi-sidebar-group {
                        border-radius: 14px;
                        padding: 0.35rem 0.5rem;
                    }

                    .fi-sidebar-nav .fi-sidebar-item a,
                    .fi-sidebar-nav .fi-sidebar-item button {
                        border-radius: 12px;
                    }

                    .fi-sidebar-nav .fi-sidebar-item a:hover,
                    .fi-sidebar-nav .fi-sidebar-item button:hover {
                        background: var(--modern-accent-soft);
                    }

                    .fi-main,
                    .fi-page,
                    .fi-page-main {
                        padding-bottom: 2rem;
                    }


                    .fi-card h1,
                    .fi-card h2,
                    .fi-card h3,
                    .fi-card h4,
                    .fi-card h5,
                    .fi-card h6 {
                        color: var(--modern-text);
                    }

                    .fi-btn,
                    .fi-button,
                    .fi-header-actions .fi-btn {
                        border-radius: 12px !important;
                        box-shadow: none;
                    }

                    .fi-btn.fi-color-primary,
                    .fi-button.fi-color-primary {
                        background: var(--modern-accent) !important;
                        border-color: var(--modern-accent) !important;
                        color: #ffffff !important;
                    }

                    .fi-table {
                        border-radius: var(--modern-radius);
                        overflow: hidden;
                        color: var(--modern-text);
                    }

                    .fi-ta-header {
                        border-bottom: 1px solid var(--modern-border);
                    }

                    .fi-ta-table thead th{
                        color: #ffffff !important;
                    }

                    .fi-ta-table thead tr {
                        background: #875a7b;
                    }

                    .fi-ta-table tbody tr {
                        background: #ffffff;
                    }

                    .fi-input, .fi-select, .fi-textarea {
                        border-radius: 12px !important;
                        background: #ffffff !important;
                        border-color: var(--modern-border) !important;
                        color: var(--modern-text) !important;
                        box-shadow: none !important;
                    }

                    .fi-input::placeholder,
                    .fi-select::placeholder,
                    .fi-textarea::placeholder {
                        color: var(--modern-muted) !important;
                    }
                </style>
            HTML)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // Widgets sudah ditangani oleh Dashboard custom
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
