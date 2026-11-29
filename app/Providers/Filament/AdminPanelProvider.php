<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\AccountWidget as WidgetsAccountWidget;
use Filament\Auth\MultiFactor\Email\EmailAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->passwordReset()
            ->emailVerification()
            ->emailChangeVerification()
            ->profile(isSimple: false)
            // ->multiFactorAuthentication([
            //     EmailAuthentication::make()
            //         ->codeExpiryMinutes(10)
            // ])
            ->globalSearch(false)
            ->brandName('Mala Nusa Admin Dashboard')
            ->brandLogo(asset('images/logo-green.png'))
            ->darkModeBrandLogo(asset('images/logo-white.png'))
            ->brandLogoHeight('2rem')
            ->favicon(asset('icons/web-icon.png'))
            
            ->colors([
                'primary' => [
                    50  => 'oklch(0.9738 0.0045 134.85)',
                    100 => 'oklch(0.9423 0.0124 137.79)',
                    200 => 'oklch(0.8843 0.0240 139.44)',
                    300 => 'oklch(0.7974 0.0479 140.27)',
                    400 => 'oklch(0.6776 0.0653 140.64)',
                    500 => 'oklch(0.5671 0.0556 140.54)',
                    600 => 'oklch(0.4987 0.0483 140.75)', // #546a50
                    700 => 'oklch(0.4361 0.0386 140.88)',
                    800 => 'oklch(0.3815 0.0301 141.37)',
                    900 => 'oklch(0.3394 0.0232 142.60)',
                    950 => 'oklch(0.2339 0.0167 145.02)',
                ],
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                WidgetsAccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
