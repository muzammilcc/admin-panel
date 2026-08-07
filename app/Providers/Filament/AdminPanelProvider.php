<?php

namespace App\Providers\Filament;

use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use App\Filament\Auth\Login;
use App\Filament\Colors\Color;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use App\Filament\Resources\WidgetsResource\Widgets\TicketList;
use Filament\Support\Colors\Color as Colors;
use Filament\Navigation\MenuItem;
use App\Filament\Resources\WidgetsResource\Widgets\SubscriptionWidgets;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->brandLogo('/images/TallyCloud.png')
            ->brandLogoHeight('6rem')
            ->darkMode(false)
            ->userMenuItems([
                'AddEmail' => MenuItem::make()
                    ->label('Add/Update Email')
                    ->url('https://admin.tallycloud.in/admin/configuration?AddEmail=true')
                    // ->url('https://sugam.sangamcrm.com/admin/configuration?AddEmail=true')
                    // ->url('http://localhost:8000/admin/configuration?AddEmail=true')
                    ->icon('heroicon-o-envelope'),
            ])
            ->favicon('/images/sugamicon.png')
            ->colors([
                'primary' => Color::Coral,
                'success' => Colors::Green,
                'warning' => Colors::Red,
                'default' => Colors::Blue,
            ])
            ->spa()
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->sidebarWidth('16rem')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                SubscriptionWidgets::class,
                TicketList::class,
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
            ])
            ->renderHook(
                // This line tells us where to render it
                'panels::body.end',
                // This is the view that will be rendered
                fn () => view('customFooter'),
            );
    }

    public function boot(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_START,
            fn(): string => '<meta name="robots" content="noindex, nofollow" />',
        );
    }
}
