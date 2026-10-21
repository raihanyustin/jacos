<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile(\App\Filament\Pages\EditProfilePage::class)
            ->brandLogo(fn () => view('filament.brand-logo'))
            ->brandLogoHeight('3.5rem')
            ->favicon(asset('Asset/LOGO-JACOS.png'))
            ->font('Inter')
            ->darkMode(false)
            ->colors([
                'primary' => Color::hex('#0D72B5'), // JACOS 60% Core Blue
                'info'    => Color::hex('#2F3181'), // JACOS 10% Core Indigo
                'warning' => Color::hex('#FFD225'), // JACOS 5% Core Flat Gold
                'success' => Color::hex('#10B981'),
                'danger'  => Color::hex('#E11D48'),
            ])
            ->navigationGroups([
                'Content Management',
                'Live Website Pages',
            ])
            ->navigationItems([
                NavigationItem::make('Homepage')
                    ->url(fn (): string => url('/'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->group('Live Website Pages')
                    ->sort(1),
                NavigationItem::make('Programs Page')
                    ->url(fn (): string => url('/programs'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->group('Live Website Pages')
                    ->sort(2),
                NavigationItem::make('News Page')
                    ->url(fn (): string => url('/news'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->group('Live Website Pages')
                    ->sort(3),
                NavigationItem::make('Career Page')
                    ->url(fn (): string => url('/career'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->group('Live Website Pages')
                    ->sort(4),
                NavigationItem::make('Admission Page')
                    ->url(fn (): string => url('/admission'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->group('Live Website Pages')
                    ->sort(5),
            ])
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn (): string => Blade::render(<<<'HTML'
                    @auth
                        <div style="display: flex; align-items: center; gap: 0.65rem; margin-right: 0.35rem; text-align: right;">
                            <div style="display: flex; flex-direction: column; line-height: 1.2;">
                                <span style="font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 0.85rem; color: #2F3181;">
                                    {{ auth()->user()->name }}
                                </span>
                                <span style="font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.06em; color: #0D72B5;">
                                    {{ auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin' }}
                                </span>
                            </div>
                        </div>
                    @endauth
                HTML)
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render(<<<'HTML'
                    <link rel="preconnect" href="https://fonts.googleapis.com">
                    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
                    <script src="https://unpkg.com/@phosphor-icons/web"></script>
                    <style>
                        /* 1. Tipografi Montserrat & Inter */
                        h1, h2, h3, h4, h5, h6,
                        .fi-header-heading,
                        .fi-sidebar-item-label,
                        .fi-sidebar-group-label,
                        .fi-btn,
                        .fi-ta-header-cell-label {
                            font-family: 'Montserrat', sans-serif !important;
                        }
                        body {
                            font-family: 'Inter', sans-serif !important;
                        }

                        /* 2. Latar Belakang Watermark Perisai JACOS (#F4F5F8) */
                        .fi-body, .fi-main-ctn {
                            background-color: #F4F5F8 !important;
                            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.06'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E") !important;
                        }

                        /* 3. Sidebar Dark Indigo (#1E205E) + Garis Kanan Emas (#FFD225) */
                        .fi-sidebar {
                            background-color: #1E205E !important;
                            border-right: 4px solid #FFD225 !important;
                        }
                        .fi-sidebar-header {
                            background-color: #1E205E !important;
                            border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
                            padding-top: 1.25rem !important;
                            padding-bottom: 1.25rem !important;
                        }

                        /* Label Grup Menu Sidebar (Warna Emas) */
                        .fi-sidebar-group-label {
                            color: rgba(255, 210, 37, 0.85) !important;
                            font-weight: 800 !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.16em !important;
                            font-size: 0.65rem !important;
                        }

                        /* Item Navigasi Sidebar Default & Hover */
                        .fi-sidebar-item-button {
                            border-radius: 0.75rem !important;
                            transition: all 0.25s ease !important;
                            padding: 0.65rem 0.9rem !important;
                        }
                        .fi-sidebar-item-label {
                            color: rgba(255, 255, 255, 0.85) !important;
                            font-weight: 700 !important;
                        }
                        .fi-sidebar-item-icon {
                            color: rgba(255, 255, 255, 0.75) !important;
                        }
                        .fi-sidebar-item-button:hover {
                            background-color: rgba(255, 255, 255, 0.1) !important;
                        }
                        .fi-sidebar-item-button:hover .fi-sidebar-item-label,
                        .fi-sidebar-item-button:hover .fi-sidebar-item-icon {
                            color: #FFD225 !important;
                        }

                        /* Item Navigasi Sidebar Aktif (Gradasi Biru-Indigo + Border Kiri Emas) */
                        .fi-sidebar-item-active .fi-sidebar-item-button {
                            background: linear-gradient(90deg, #0D72B5 0%, #2F3181 100%) !important;
                            border-left: 4px solid #FFD225 !important;
                            box-shadow: 0 10px 20px -5px rgba(13, 114, 181, 0.35) !important;
                        }
                        .fi-sidebar-item-active .fi-sidebar-item-label {
                            color: #FFFFFF !important;
                        }
                        .fi-sidebar-item-active .fi-sidebar-item-icon {
                            color: #FFD225 !important;
                        }

                        /* Badge Angka di Sidebar */
                        .fi-sidebar-item .fi-badge {
                            background-color: #FFD225 !important;
                            color: #2F3181 !important;
                            font-weight: 800 !important;
                            border-radius: 9999px !important;
                        }

                        /* 4. Topbar & Header Halaman */
                        .fi-topbar nav {
                            background-color: rgba(255, 255, 255, 0.95) !important;
                            backdrop-filter: blur(12px) !important;
                            border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
                            box-shadow: 0 12px 32px -10px rgba(47, 49, 129, 0.1) !important;
                        }
                        .fi-header-heading {
                            color: #2F3181 !important;
                            font-weight: 800 !important;
                        }

                        /* 5. Kartu Section, Form & Tabel Editorial */
                        .fi-section, .fi-ta-ctn, .fi-wi-stats-overview-stat {
                            border-radius: 1.5rem !important;
                            border: 1px solid #F1F5F9 !important;
                            box-shadow: 0 24px 48px -15px rgba(13, 114, 181, 0.1) !important;
                        }
                        .fi-ta-header-toolbar, .fi-ta-thead {
                            background-color: #F8FAFC !important;
                        }
                        .fi-ta-header-cell-label {
                            color: #2F3181 !important;
                            font-weight: 800 !important;
                            text-transform: uppercase !important;
                            font-size: 0.7rem !important;
                            letter-spacing: 0.06em !important;
                        }

                        /* Tombol Utama Beraksen Emas / Indigo */
                        .fi-btn-color-primary {
                            background-color: #2F3181 !important;
                            color: #FFFFFF !important;
                            font-weight: 800 !important;
                            border-radius: 0.75rem !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.05em !important;
                        }
                        .fi-btn-color-primary:hover {
                            background-color: #0D72B5 !important;
                        }

                        /* 6. Halaman Login Admin Bertema JACOS */
                        .fi-simple-layout {
                            background-image:
                                linear-gradient(
                                    rgba(0, 0, 0, 0.6),
                                    rgba(0, 0, 0, 0.2)
                                ),
                                url('/Asset/Login Background.png') !important;

                            background-size: cover !important;
                            background-position: center !important;
                            background-repeat: no-repeat !important;
                        }
                        .fi-simple-main {
                            border-radius: 2rem !important;
                            border: 2px solid #0D72B5 !important;
                            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45) !important;
                        }
                        .fi-simple-header .fi-logo {
                            content: url('/Asset/LOGO-JACOS-HORIZONTAL.png') !important;
                            height: 10rem !important;
                            width: auto !important;
                            max-width: 100% !important;
                            object-fit: contain;
                        }
                    </style>
                HTML)
                
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
           // ->widgets([
           //     \App\Filament\Widgets\JacosDashboardOverview::class,
           // ])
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