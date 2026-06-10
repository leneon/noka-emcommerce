<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') — korastore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 font-sans antialiased" x-data="{ sidebarOpen: false }">

    {{-- HEADER --}}
    <header class="bg-orange-500 text-white px-4 md:px-5 py-4 flex items-center justify-between flex-shrink-0 fixed top-0 left-0 right-0 z-50 h-16">
        {{-- Burger mobile --}}
        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-white hover:text-orange-100 transition-colors p-1" aria-label="Menu">
            <svg x-show="!sidebarOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg x-show="sidebarOpen"  class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        {{-- Logo --}}
        <a href="{{ route('admin.dashboard') }}" class="text-white font-extrabold text-2xl tracking-tight absolute left-1/2 -translate-x-1/2 lg:static lg:translate-x-0">
            korastore
        </a>

        {{-- Bouton retour accueil --}}
        <a href="/" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-white hover:bg-orange-600 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span class="hidden md:inline">Boutique</span>
        </a>
    </header>

    {{-- LAYOUT --}}
    <div class="flex h-screen pt-16">

        {{-- SIDEBAR MOBILE (drawer) --}}
        <div x-show="sidebarOpen" class="fixed inset-0 bg-black/30 backdrop-blur-sm lg:hidden z-40" @click="sidebarOpen = false"></div>
        <nav x-show="sidebarOpen"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
             class="fixed inset-y-0 left-0 top-16 w-64 bg-white z-50 overflow-y-auto shadow-xl lg:hidden"
             aria-label="Navigation mobile">
            @include('layouts._sidebar')
        </nav>

        {{-- SIDEBAR DESKTOP --}}
        <aside class="hidden lg:flex flex-col w-64 flex-shrink-0 bg-white border-r border-orange-50 overflow-y-auto">
            @include('layouts._sidebar')
        </aside>

        {{-- CONTENU PRINCIPAL --}}
        <main class="flex-1 overflow-y-auto">
            {{-- Flash messages --}}
            @if(session('success'))
                <div class="mx-6 mt-4 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mx-6 mt-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
