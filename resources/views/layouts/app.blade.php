<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Arya Villas KPI') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600|figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-50/60 text-slate-800 selection:bg-amber-500/20">

    <div class="min-h-screen flex relative overflow-hidden"
        x-data="{ sidebarExpanded: window.innerWidth >= 768 }"
        @resize.window="if (window.innerWidth >= 768) sidebarExpanded = true">

        <div x-show="sidebarExpanded && window.innerWidth < 768"
            @click="sidebarExpanded = false"
            class="fixed inset-0 bg-slate-950/40 backdrop-blur-xs z-40 md:hidden"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">
        </div>

        <aside id="sidebar"
            :class="sidebarExpanded ? 'translate-x-0 w-64' : '-translate-x-full md:translate-x-0 w-0 md:w-20'"
            class="bg-slate-900 border-r border-slate-800 flex flex-col justify-between transition-all duration-300 ease-in-out z-50 shrink-0 shadow-xl h-screen fixed left-0 top-0 text-slate-300 transform md:transform-none">

            <div class="overflow-y-auto flex-1 no-scrollbar">
                <div class="h-20 flex items-center px-6 border-b border-slate-800/60 justify-between">
                    <div class="flex items-center space-x-3 selection:bg-transparent">
                        <div class="w-9 h-9 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center font-serif text-xl font-bold text-slate-900 shadow-md shadow-amber-500/20 shrink-0">
                            H
                        </div>
                        <span x-show="sidebarExpanded" class="font-serif font-semibold tracking-wide text-lg text-white">
                            Arya <span class="text-amber-400">Villas</span>
                        </span>
                    </div>
                    <button @click="sidebarExpanded = false" class="text-slate-400 hover:text-white md:hidden">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <nav class="p-4 space-y-1">
                    <!-- MENU UTAMA (Dikembalikan ke desain asli) -->
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-amber-500/10 to-transparent border-l-4 border-amber-500 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-amber-400' : 'text-slate-500 group-hover:text-amber-400' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span x-show="sidebarExpanded" class="text-sm">Overview Dashboard</span>
                    </a>

                    <a href="{{ route('tasks.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('tasks.index') ? 'bg-gradient-to-r from-amber-500/10 to-transparent border-l-4 border-amber-500 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('tasks.index') ? 'text-amber-400' : 'text-slate-500 group-hover:text-amber-400' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                        <span x-show="sidebarExpanded" class="text-sm">Daily Tasks List</span>
                    </a>

                    @if(Auth::user()->role === 'superadmin')
                    <a href="{{ route('admin.user.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.user.*') ? 'bg-gradient-to-r from-amber-500/10 to-transparent border-l-4 border-amber-500 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.user.*') ? 'text-amber-400' : 'text-slate-500 group-hover:text-amber-400' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span x-show="sidebarExpanded" class="text-sm">Employee Data</span>
                    </a>
                    @endif

                    <div class="pt-5 px-4 text-[10px] font-bold uppercase tracking-wider text-slate-500" x-show="sidebarExpanded">
                        Operational Modules
                    </div>

                    <!-- ARRAY DEPARTEMEN -->
                    @php
                    $departments = [
                    ['name' => 'Housekeeping (HK)', 'code' => 'HK', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                    ['name' => 'Engineering (ENG)', 'code' => 'ENG', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                    ['name' => 'Front Office (FO)', 'code' => 'FO', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ['name' => 'SPA', 'code' => 'SPA', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['name' => 'Wayang', 'code' => 'WAYANG', 'icon' => 'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['name' => 'Accounting', 'code' => 'ACCT', 'icon' => 'M9 7h6m0 10v-3.5a3 3 0 00-3-3h-1m-1 0H9m1 0h1m-1 0H9m-3 8h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2z'],
                    ['name' => 'Restaurant', 'code' => 'RESTO', 'icon' => 'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z'],
                    ['name' => 'Information Tech (IT)', 'code' => 'IT', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z']
                    ];
                    @endphp

                    <!-- LOOP DEPARTEMEN -->
                    @foreach($departments as $dept)
                    @if(Auth::user()->role === 'superadmin' || Auth::user()->department === $dept['code'])

                    @php
                    // Logic untuk mengecek apakah sedang di rute departemen ini (misal hk.*, it.*)
                    $routePrefix = strtolower($dept['code']) . '.*';
                    $isActive = request()->routeIs($routePrefix);
                    @endphp

                    <div x-data="{ open: {{ $isActive ? 'true' : 'false' }} }">
                        <!-- Desain tombol dikembalikan ke desain asli Anda dengan border-l-4 -->
                        <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 group focus:outline-none {{ $isActive ? 'bg-gradient-to-r from-amber-500/10 to-transparent border-l-4 border-amber-500 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 {{ $isActive ? 'text-amber-400' : 'text-slate-500 group-hover:text-amber-400' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $dept['icon'] }}"></path>
                                </svg>
                                <span x-show="sidebarExpanded" class="text-sm font-medium">{{ $dept['name'] }}</span>
                            </div>
                            <svg x-show="sidebarExpanded" :class="open ? 'rotate-180' : ''" class="w-3 h-3 text-slate-500 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="open && sidebarExpanded" class="mt-1 pl-10 space-y-1 selection:bg-transparent">
                            @if($dept['code'] === 'HK')
                            <!-- Desain sub-menu dikembalikan ke desain asli Anda -->
                            @foreach([
                            'Linen & Amenities' => 'hk.inventory.index',
                            'Room Daily Worksheet' => 'hk.room_worksheet.index',
                            'Public Area Logs' => 'hk.public_area.index',
                            'HK Special Projects' => 'hk.special_projects.index',
                            'Housekeeping Duty Roster' => 'hk.roster.index'
                            ] as $label => $route)
                            <a href="{{ route($route) }}" class="block py-2 px-3 text-xs font-medium rounded-lg transition-all {{ request()->routeIs($route) ? 'text-amber-400 font-semibold bg-slate-800/20' : 'text-slate-400 hover:text-white hover:bg-slate-800/30' }}">
                                <span class="text-amber-500/70 mr-1">○</span> {{ $label }}
                            </a>
                            @endforeach
                            @elseif($dept['code'] === 'IT')
                            <a href="{{ route('it.network.index') }}" class="block py-2 px-3 text-xs font-medium rounded-lg {{ request()->routeIs('it.network.*') ? 'text-amber-400 font-bold bg-slate-800/40' : 'text-slate-400 hover:text-white' }}">○ Network Overview</a>
                            <a href="{{ route('it.assets.index') }}" class="block py-2 px-3 text-xs font-medium rounded-lg {{ request()->routeIs('it.assets.*') ? 'text-amber-400 font-bold bg-slate-800/40' : 'text-slate-400 hover:text-white' }}">○ Asset Inventory</a>
                            <a href="{{ route('it.logs.index') }}" class="block py-2 px-3 text-xs font-medium rounded-lg {{ request()->routeIs('it.logs.*') ? 'text-amber-400 font-bold bg-slate-800/40' : 'text-slate-400 hover:text-white' }}">○ System Logs</a>
                            <a href="{{ route('it.tasks.index') }}"
                                class="block py-2 px-3 text-xs font-medium rounded-lg 
   {{ request()->routeIs('it.tasks.*') ? 'text-amber-400 font-bold bg-slate-800/40' : 'text-slate-400 hover:text-white' }}">
                                ○ Operational Tasks
                            </a>
                            @else
                            <a href="#" class="block py-2 px-3 text-xs font-medium rounded-lg transition-all text-slate-400 hover:text-white hover:bg-slate-800/30">
                                <span class="text-amber-500/70 mr-1">○</span> Dashboard {{ $dept['code'] }}
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif
                    @endforeach
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800/60 bg-slate-950/40 shrink-0">
                <div class="flex items-center space-x-3 px-2">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-amber-500 flex items-center justify-center font-bold text-xs text-slate-950 shrink-0 shadow-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div x-show="sidebarExpanded" class="overflow-hidden">
                        <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[9px] bg-slate-800 px-1.5 py-0.5 rounded text-amber-400 font-bold uppercase tracking-wider inline-block">{{ Auth::user()->role }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <div id="main-content"
            :class="sidebarExpanded ? 'md:pl-64 pl-0' : 'md:pl-20 pl-0'"
            class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto transition-all duration-300 ease-in-out w-full">

            <header class="h-20 bg-white border-b border-slate-200/80 flex items-center justify-between px-4 md:px-8 shrink-0 z-20 shadow-sm sticky top-0 w-full">
                <div class="flex items-center space-x-4 md:space-x-6 min-w-0 flex-1">
                    <button @click="sidebarExpanded = !sidebarExpanded" class="p-2.5 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 border border-transparent hover:border-slate-200/60 shadow-sm transition-all focus:outline-none shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                        </svg>
                    </button>

                    @if (isset($header))
                    <div class="min-w-0 flex-1 pr-2 truncate">{{ $header }}</div>
                    @endif
                </div>

                <div class="flex items-center space-x-3 md:space-x-6 shrink-0">
                    <div class="text-right hidden sm:block">
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Departemen</p>
                        <p class="text-xs font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-md mt-0.5 shadow-sm">{{ Auth::user()->department }}</p>
                    </div>

                    <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center space-x-1 px-2.5 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-100 rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span class="hidden xs:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 py-4 px-3 md:py-8 md:px-8 w-full max-w-full overflow-x-hidden">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>