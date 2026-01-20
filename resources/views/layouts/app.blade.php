<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-100">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
            <aside class="hidden lg:flex lg:flex-col lg:w-72 flex-shrink-0 bg-[#1E4ED8] text-white relative z-30 h-screen overflow-y-auto">
                @include('layouts.sidebar')
            </aside>

            <div class="flex-1 flex flex-col min-w-0">
                <header class="bg-white shadow-sm">
                    <div class="flex items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
                        <div class="flex items-center gap-3">
                            <button type="button" class="lg:hidden text-slate-600" @click="sidebarOpen = true">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <div class="text-sm text-slate-500">MONITORING-CEEAC</div>
                        </div>
                        <div class="flex items-center gap-3">
                            @php
                                $unreadNotifications = Auth::user()?->unreadNotifications()->latest()->take(5)->get() ?? collect();
                                $readNotifications = Auth::user()?->readNotifications()->latest()->take(5)->get() ?? collect();
                                $unreadCount = $unreadNotifications->count();
                            @endphp
                            <x-dropdown align="right" width="80">
                                <x-slot name="trigger">
                                    <button class="relative inline-flex items-center justify-center w-9 h-9 rounded-full text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition" aria-label="Notifications">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.17V11a6 6 0 00-12 0v3.17a2 2 0 01-.6 1.43L4 17h5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v1a3 3 0 006 0v-1" />
                                        </svg>
                                        @if ($unreadCount > 0)
                                            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-xs flex items-center justify-center">
                                                {{ $unreadCount }}
                                            </span>
                                        @endif
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <div class="w-80">
                                        <div class="flex items-center justify-between px-4 py-2 border-b border-slate-100">
                                            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Notifications</div>
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('notifications.index') }}" class="text-xs text-slate-500">Historique</a>
                                                @if ($unreadCount > 0)
                                                <form method="POST" action="{{ route('notifications.read-all') }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-xs text-blue-600">Tout marquer lu</button>
                                                </form>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="max-h-80 overflow-y-auto">
                                            @forelse ($unreadNotifications as $notification)
                                                @php
                                                    $data = $notification->data ?? [];
                                                    $isCritical = ($data['priorite'] ?? null) === 'critique';
                                                @endphp
                                                <form method="POST" action="{{ route('notifications.read', $notification) }}" class="border-b border-slate-100">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="redirect" value="{{ $data['lien'] ?? url()->current() }}">
                                                    <button type="submit" class="w-full text-left px-4 py-3 hover:bg-slate-50">
                                                        <div class="text-sm font-semibold text-slate-800">
                                                            {{ $data['title'] ?? 'Action requise' }}
                                                        </div>
                                                        @if ($isCritical)
                                                            <div class="mt-1">
                                                                <span class="inline-flex items-center rounded-full bg-rose-100 text-rose-700 px-2 py-0.5 text-[11px] font-semibold">Critique</span>
                                                            </div>
                                                        @endif
                                                        <div class="text-xs text-slate-600 mt-1">
                                                            {{ $data['message'] ?? 'Une action est requise.' }}
                                                        </div>
                                                        <div class="text-[11px] text-slate-500 mt-1">
                                                            {{ $data['etat'] ?? 'Etat inconnu' }} • {{ $data['action'] ?? 'Action' }}
                                                            @if (!empty($data['date_limite']))
                                                                • Limite {{ $data['date_limite'] }}
                                                            @endif
                                                        </div>
                                                    </button>
                                                </form>
                                            @empty
                                                <div class="px-4 py-6 text-sm text-slate-500">Aucune notification en attente.</div>
                                            @endforelse

                                            @if ($readNotifications->isNotEmpty())
                                                <div class="px-4 py-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50">Lues</div>
                                                @foreach ($readNotifications as $notification)
                                                    @php
                                                        $data = $notification->data ?? [];
                                                        $isCritical = ($data['priorite'] ?? null) === 'critique';
                                                    @endphp
                                                    <a href="{{ $data['lien'] ?? '#' }}" class="block border-b border-slate-100 px-4 py-3 hover:bg-slate-50">
                                                        <div class="text-sm text-slate-700">
                                                            {{ $data['title'] ?? 'Notification' }}
                                                        </div>
                                                        @if ($isCritical)
                                                            <div class="mt-1">
                                                                <span class="inline-flex items-center rounded-full bg-rose-100 text-rose-700 px-2 py-0.5 text-[11px] font-semibold">Critique</span>
                                                            </div>
                                                        @endif
                                                        <div class="text-[11px] text-slate-500 mt-1">
                                                            {{ $data['etat'] ?? 'Etat inconnu' }} • {{ $data['action'] ?? 'Action' }}
                                                        </div>
                                                    </a>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </x-slot>
                            </x-dropdown>

                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-slate-600 bg-white hover:text-slate-800 focus:outline-none transition ease-in-out duration-150">
                                        <div>{{ Auth::user()->name }}</div>

                                        <div class="ms-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link :href="route('profile.edit')">
                                        {{ __('Profile') }}
                                    </x-dropdown-link>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault();
                                                            this.closest('form').submit();">
                                            {{ __('Log Out') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                    @isset($header)
                        <div class="border-t border-slate-100">
                            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </div>
                    @endisset
                </header>

                <main class="flex-1">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                        <x-flash-messages />
                    </div>
                    {{ $slot }}
                </main>
            </div>

            <div x-show="sidebarOpen" class="fixed inset-0 z-40 lg:hidden" x-cloak>
                <div class="absolute inset-0 bg-slate-900/40" @click="sidebarOpen = false"></div>
                <aside class="absolute inset-y-0 left-0 w-72 bg-[#1E4ED8] text-white shadow-xl relative z-50 h-full overflow-y-auto">
                    <div class="flex items-center justify-between px-4 py-4 border-b border-white/10">
                        <div class="text-sm font-semibold tracking-wide">MONITORING-CEEAC</div>
                        <button type="button" @click="sidebarOpen = false">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    @include('layouts.sidebar')
                </aside>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
