<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CargoTrace') — Global Shipment Visibility</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

    <style>
        .leaflet-container { font-family: inherit; z-index: 1; }
        @media print {
            #sidebar, #sidebar-backdrop, header, .no-print { display: none !important; }
            body { background: #ffffff !important; }
            main { padding: 0 !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
<div class="min-h-screen flex">
    {{-- Mobile Backdrop --}}
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>

    {{-- Left Sidebar (Royal Navy) --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#0B1E3D] text-slate-300 flex flex-col transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 ease-in-out shrink-0">
        {{-- Brand Logo --}}
        <div class="h-16 flex items-center gap-3 px-6 border-b border-[#1E3A8A]/60">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white shadow-md shadow-blue-600/25 border border-[#38BDF8]/30 shrink-0">
                <svg class="w-7 h-7" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="28" y="10" width="8" height="6" rx="1.5" fill="currentColor"/>
                    <rect x="18" y="16" width="28" height="10" rx="2" fill="currentColor" fill-opacity="0.92"/>
                    <rect x="22" y="19" width="4" height="4" rx="1" fill="#2563EB"/>
                    <rect x="30" y="19" width="4" height="4" rx="1" fill="#2563EB"/>
                    <rect x="38" y="19" width="4" height="4" rx="1" fill="#2563EB"/>
                    <path d="M10 27 L32 22 L54 27 L48 40 Q32 37 16 40 Z" fill="currentColor"/>
                    <path d="M12 46 Q22 43 32 46 T52 46" stroke="#38BDF8" stroke-width="2.6" stroke-linecap="round"/>
                    <path d="M16 53 Q24 50.5 32 53 T48 53" stroke="#38BDF8" stroke-width="2.4" stroke-linecap="round" stroke-opacity="0.8"/>
                </svg>
            </div>
            <span class="text-white font-bold text-lg tracking-tight">CargoTrace</span>
        </div>

        {{-- Navigation --}}
        @php
            $navActive = 'bg-gradient-to-r from-[#2563EB]/30 to-[#1D4ED8]/15 text-white border-l-2 border-[#38BDF8] shadow-sm';
            $navIdle = 'hover:bg-gradient-to-r hover:from-[#2563EB]/20 hover:to-[#1D4ED8]/10 hover:text-white border-l-2 border-transparent';
        @endphp
        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto text-sm font-medium">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('*.dashboard', 'dashboard') ? $navActive : $navIdle }}">
                <svg class="w-5 h-5 {{ request()->routeIs('*.dashboard', 'dashboard') ? 'text-[#38BDF8]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span data-i18n="nav.dashboard">Dashboard</span>
            </a>

            <a href="{{ route('shipments.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('shipments.*') ? $navActive : $navIdle }}">
                <svg class="w-5 h-5 {{ request()->routeIs('shipments.*') ? 'text-[#38BDF8]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span data-i18n="nav.shipments">Shipments</span>
            </a>

            <a href="{{ route('tracking.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('tracking.*') ? $navActive : $navIdle }}">
                <svg class="w-5 h-5 {{ request()->routeIs('tracking.*') ? 'text-[#38BDF8]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span data-i18n="nav.tracking">Tracking</span>
            </a>

            <a href="{{ route('exceptions.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('exceptions.*') ? $navActive : $navIdle }}">
                <svg class="w-5 h-5 {{ request()->routeIs('exceptions.*') ? 'text-[#38BDF8]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span data-i18n="nav.exceptions">Exceptions</span>
            </a>

            <a href="{{ route('reports.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('reports.*') ? $navActive : $navIdle }}">
                <svg class="w-5 h-5 {{ request()->routeIs('reports.*') ? 'text-[#38BDF8]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span data-i18n="nav.reports">Reports</span>
            </a>

            @if(auth()->user()->isAdmin())
                <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500" data-i18n="nav.administration">
                    Administration
                </div>

                <a href="{{ route('admin.carriers.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('admin.carriers.*') ? $navActive : $navIdle }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.carriers.*') ? 'text-[#38BDF8]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <span data-i18n="nav.carriers">Carriers</span>
                </a>

                <a href="{{ route('admin.locations.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('admin.locations.*') ? $navActive : $navIdle }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.locations.*') ? 'text-[#38BDF8]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span data-i18n="nav.locations">Locations</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('admin.users.*') ? $navActive : $navIdle }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.users.*') ? 'text-[#38BDF8]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span data-i18n="nav.users">Users</span>
                </a>

                <a href="{{ route('admin.audit-logs.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('admin.audit-logs.*') ? $navActive : $navIdle }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.audit-logs.*') ? 'text-[#38BDF8]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span data-i18n="nav.audit_logs">Audit Logs</span>
                </a>
            @endif
        </nav>

        {{-- Bottom Logout --}}
        <div class="p-3 border-t border-slate-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-rose-500/10 hover:text-rose-400 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span data-i18n="nav.sign_out">Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Wrapper --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Light Header --}}
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-xl font-bold text-slate-800 truncate" data-i18n-page>@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-3 sm:gap-4">
                {{-- Global Search --}}
                <form action="{{ route('shipments.index') }}" method="GET" class="hidden md:flex items-center relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search shipment..." data-i18n-placeholder="header.search_placeholder"
                           class="pl-9 pr-4 py-1.5 w-56 lg:w-64 rounded-lg border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </form>

                {{-- Language Switcher Dropdown --}}
                <div class="relative" id="lang-wrapper">
                    <button type="button" onclick="toggleDropdown('lang-dropdown')"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-[#BFDBFE] bg-white hover:bg-blue-50/70 text-xs font-semibold text-[#0B1E3D] shadow-sm transition">
                        <span id="current-lang-label">🌐 EN</span>
                        <svg class="w-3.5 h-3.5 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div id="lang-dropdown" class="hidden absolute right-0 mt-2 w-48 rounded-xl bg-[#0B1E3D] border border-[#1E3A8A] shadow-xl overflow-hidden z-50 text-slate-200">
                        <button type="button" onclick="setLanguage('en')" class="w-full text-left px-3.5 py-2 text-xs hover:bg-[#1E3A8A]/60 hover:text-white flex items-center justify-between transition">
                            <span>English</span><span class="text-[#38BDF8] font-bold">EN</span>
                        </button>
                        <button type="button" onclick="setLanguage('id')" class="w-full text-left px-3.5 py-2 text-xs hover:bg-[#1E3A8A]/60 hover:text-white flex items-center justify-between transition">
                            <span>Bahasa Indonesia</span><span class="text-[#38BDF8] font-bold">ID</span>
                        </button>
                        <button type="button" onclick="setLanguage('zh')" class="w-full text-left px-3.5 py-2 text-xs hover:bg-[#1E3A8A]/60 hover:text-white flex items-center justify-between transition">
                            <span>中文 (Mandarin)</span><span class="text-[#38BDF8] font-bold">ZH</span>
                        </button>
                    </div>
                </div>

                {{-- Notification Bell Dropdown --}}
                <div class="relative" id="notif-wrapper">
                    <button type="button" onclick="toggleDropdown('notif-dropdown')" class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if(($headerUnreadCount ?? 0) > 0)
                            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $headerUnreadCount > 99 ? '99+' : $headerUnreadCount }}
                            </span>
                        @endif
                    </button>

                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                            <span class="font-semibold text-sm text-slate-800">Notifications</span>
                            <a href="{{ route('notifications.index') }}" class="text-xs text-blue-600 hover:underline">View all</a>
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            @forelse($headerNotifications ?? [] as $notif)
                                <div class="px-4 py-3 {{ $notif->is_read ? 'bg-white' : 'bg-blue-50/60' }} flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-slate-800 truncate">{{ $notif->title }}</p>
                                        <p class="text-xs text-slate-600 mt-0.5 line-clamp-2">{{ $notif->message }}</p>
                                        <p class="text-[11px] text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                    </div>
                                    @if(! $notif->is_read)
                                        <form method="POST" action="{{ route('notifications.read', $notif) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="Mark as read" class="text-[11px] text-blue-600 hover:underline shrink-0">Read</button>
                                        </form>
                                    @endif
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-500">
                                    Belum ada notifikasi.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- User Profile Dropdown --}}
                @php
                    $user = auth()->user();
                    $initials = collect(explode(' ', $user->name))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                    $roleColors = [
                        'admin' => 'bg-indigo-100 text-indigo-700',
                        'operator' => 'bg-blue-100 text-blue-700',
                        'customer' => 'bg-sky-100 text-sky-700',
                    ];
                    $settingsRoute = $user->isAdmin() ? route('admin.users.index') : route('notifications.index');
                @endphp
                <div class="relative pl-2 border-l border-slate-200" id="profile-wrapper">
                    <button type="button" onclick="toggleDropdown('profile-dropdown')"
                            class="flex items-center gap-2.5 px-2 py-1 rounded-xl hover:bg-slate-100 transition focus:outline-none focus:ring-2 focus:ring-[#38BDF8]/40">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#2563EB] to-[#1D4ED8] text-white text-xs font-bold flex items-center justify-center shrink-0 shadow-sm">
                            {{ $initials }}
                        </div>
                        <div class="hidden sm:block leading-tight text-left">
                            <p class="text-sm font-semibold text-slate-800">{{ $user->name }}</p>
                            <span class="inline-block text-[10px] font-bold uppercase px-1.5 py-0.5 rounded {{ $roleColors[$user->role] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $user->role }}
                            </span>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- Dark Modern Dropdown --}}
                    <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-64 rounded-xl bg-[#0B1E3D] border border-[#1E3A8A] shadow-2xl overflow-hidden z-50 text-slate-200">
                        <div class="px-4 py-3.5 border-b border-[#1E3A8A] bg-[#0B1E3D]">
                            <p class="text-sm font-semibold text-white truncate">{{ $user->name }}</p>
                            <p class="text-xs text-slate-400 truncate mt-0.5">{{ $user->email }}</p>
                            <span class="inline-flex items-center mt-2 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-[#38BDF8]/15 text-[#38BDF8] border border-[#38BDF8]/30">
                                ROLE: {{ strtoupper($user->role) }}
                            </span>
                        </div>

                        <div class="py-1.5">
                            <button type="button" onclick="openSettingsModal(event)"
                                    class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-300 hover:bg-[#1E3A8A]/50 hover:text-white transition">
                                <svg class="w-4 h-4 text-[#38BDF8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span data-i18n="profile.settings">Settings &amp; Organization</span>
                            </button>

                            <a href="{{ route('reports.index') }}" onclick="event.stopPropagation()"
                               class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-300 hover:bg-[#1E3A8A]/50 hover:text-white transition">
                                <svg class="w-4 h-4 text-[#38BDF8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span data-i18n="profile.reports">Export &amp; Reports</span>
                            </a>
                        </div>

                        <div class="border-t border-[#1E3A8A] p-1.5">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-[#F87171] hover:bg-[#F87171]/10 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span data-i18n="nav.sign_out">Sign Out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-4 sm:p-6 space-y-5">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 font-bold">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
                    <p class="font-semibold mb-1">Terjadi kesalahan validasi:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Settings & Organization Modal (Accessible for all roles) --}}
@php
    $modalUser = auth()->user();
    $modalOrg = session('company_name') ?: 'CargoTrace Global Logistics';
    $modalPhone = session('phone') ?: '-';
@endphp
<div id="settingsOrgModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#07142B]/80 backdrop-blur-sm no-print"
     role="dialog" aria-modal="true" aria-labelledby="settingsOrgModalTitle"
     onclick="if (event.target === this) closeSettingsModal()">
    <div class="w-full max-w-lg bg-[#0B1E3D] border border-[#1E3A8A] rounded-2xl shadow-2xl overflow-hidden text-slate-200">
        <div class="px-5 py-4 border-b border-[#1E3A8A] flex items-center justify-between">
            <div>
                <h3 id="settingsOrgModalTitle" class="text-base font-bold text-white" data-i18n="profile.settings">Settings &amp; Organization</h3>
                <p class="text-xs text-[#38BDF8]">Account profile, organization details &amp; display preferences</p>
            </div>
            <button type="button" onclick="closeSettingsModal()" aria-label="Close modal"
                    class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-[#1E3A8A]/60 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-5 space-y-4 text-xs">
            <div class="rounded-xl bg-[#0F274D] border border-[#1E3A8A] p-4 space-y-2.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#38BDF8]">Account &amp; Organization</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <p class="text-slate-400">Full Name</p>
                        <p class="font-semibold text-white mt-0.5">{{ $modalUser->name }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Email Address</p>
                        <p class="font-semibold text-white mt-0.5 truncate">{{ $modalUser->email }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Organization / Company</p>
                        <p class="font-semibold text-white mt-0.5">{{ $modalOrg }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Role &amp; Contact</p>
                        <p class="font-semibold text-[#38BDF8] mt-0.5 uppercase">{{ $modalUser->role }} <span class="text-slate-400 font-normal normal-case">({{ $modalPhone }})</span></p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-[#0F274D] border border-[#1E3A8A] p-4 space-y-2.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#38BDF8]">Language Preference</p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="setLanguage('en')" class="px-3 py-2 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] hover:border-[#38BDF8] text-white font-semibold transition">
                        English (EN)
                    </button>
                    <button type="button" onclick="setLanguage('id')" class="px-3 py-2 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] hover:border-[#38BDF8] text-white font-semibold transition">
                        Indonesia (ID)
                    </button>
                    <button type="button" onclick="setLanguage('zh')" class="px-3 py-2 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] hover:border-[#38BDF8] text-white font-semibold transition">
                        中文 (ZH)
                    </button>
                </div>
            </div>

            @if($modalUser->isAdmin())
                <div class="flex items-center justify-between rounded-xl bg-[#2563EB]/15 border border-[#38BDF8]/30 px-4 py-3">
                    <span class="text-sky-100">Manage system users, carriers &amp; locations</span>
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-1.5 rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] text-white font-semibold transition">
                        User Management
                    </a>
                </div>
            @endif
        </div>

        <div class="px-5 py-3 bg-[#0F274D] border-t border-[#1E3A8A] flex justify-end">
            <button type="button" onclick="closeSettingsModal()"
                    class="px-4 py-1.5 text-xs font-semibold rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] text-white transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    function openSettingsModal(e) {
        if (e) e.stopPropagation();
        const profileDropdown = document.getElementById('profile-dropdown');
        if (profileDropdown) profileDropdown.classList.add('hidden');
        const modal = document.getElementById('settingsOrgModal');
        if (modal) modal.classList.remove('hidden');
    }

    function closeSettingsModal() {
        const modal = document.getElementById('settingsOrgModal');
        if (modal) modal.classList.add('hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeSettingsModal();
        }
    });

    function toggleDropdown(id) {
        const target = document.getElementById(id);
        ['notif-dropdown', 'profile-dropdown', 'lang-dropdown'].forEach((otherId) => {
            if (otherId !== id) {
                const el = document.getElementById(otherId);
                if (el) el.classList.add('hidden');
            }
        });
        if (target) target.classList.toggle('hidden');
    }

    document.addEventListener('click', function (e) {
        const pairs = [
            { wrapper: 'notif-wrapper', dropdown: 'notif-dropdown' },
            { wrapper: 'profile-wrapper', dropdown: 'profile-dropdown' },
            { wrapper: 'lang-wrapper', dropdown: 'lang-dropdown' },
        ];
        pairs.forEach(({ wrapper, dropdown }) => {
            const w = document.getElementById(wrapper);
            const d = document.getElementById(dropdown);
            if (w && d && !w.contains(e.target)) {
                d.classList.add('hidden');
            }
        });
    });
</script>
@include('partials.i18n')
@stack('scripts')
</body>
</html>

