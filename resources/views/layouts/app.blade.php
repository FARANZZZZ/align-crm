<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CRM') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Montserrat:wght@300;400;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    <style>[x-cloak] { display: none !important; }</style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body bg-surface text-ink antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">

        <!-- Mobile top bar (hamburger + logo) -->
        <div class="md:hidden fixed top-0 left-0 right-0 z-30 bg-ink text-white flex items-center justify-between px-4 py-3 border-b border-white/10">
            <x-logo variant="dark" class="h-7 w-auto" />
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 -mr-2" aria-label="Toggle menu">
                <svg x-show="!sidebarOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="sidebarOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Overlay backdrop (mobile only, shown when sidebar open) -->
        <div x-show="sidebarOpen"
             x-cloak
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-black/50 z-30 md:hidden">
        </div>

    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="w-64 bg-ink text-white flex flex-col shrink-0 fixed inset-y-0 left-0 z-40 transition-transform duration-200 ease-in-out
            md:translate-x-0 md:sticky md:top-0 md:h-screen md:flex">
            <div class="px-6 py-5 border-b border-white/10">
                <x-logo variant="dark" class="h-8 w-auto" />
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                @php
                    $navItems = [
                        ['route' => 'dashboard', 'group' => 'dashboard', 'label' => 'Dashboard', 'icon' => ''],
                        ['route' => 'leads.index', 'group' => 'leads', 'label' => 'Leads', 'icon' => ''],
                        ['route' => 'customers.index', 'group' => 'customers', 'label' => 'Customers', 'icon' => ''],
                        ['route' => 'deals.index', 'group' => 'deals', 'label' => 'Deals', 'icon' => ''],
                        ['route' => 'deals.board', 'group' => 'deals.board', 'label' => 'Pipeline', 'icon' => ''],
                        ['route' => 'tasks.index', 'group' => 'tasks', 'label' => 'Tasks', 'icon' => ''],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @click="sidebarOpen = false"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs($item['group'].'*')
                                 ? 'bg-primary text-white'
                                 : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <span class="text-base w-5 text-center">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="px-3 py-4 border-t border-white/10">
                <div>
                    <div>
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <a href="{{ route('profile.edit') }}" class="text-xs text-white/50 hover:text-white/80">Account settings</a>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-3 py-2 text-sm text-white/60 hover:text-white hover:bg-white/10 rounded-lg mt-1">
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0 pt-14 md:pt-0">
            @isset($header)
                <header class="bg-white border-b border-gray-200 px-4 py-5 md:px-8">
                    <div class="font-display">{{ $header }}</div>
                </header>
            @endisset

            <main class="flex-1 p-4 md:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
