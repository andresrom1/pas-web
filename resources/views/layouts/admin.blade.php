<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased bg-[#020617] text-gray-200">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 border-r border-slate-800 bg-[#020617] flex flex-col">
            <div class="p-6">
                <div class="flex items-center gap-2">
                    <div
                        class="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center shadow-lg shadow-emerald-500/20">
                        <span class="text-white font-bold">P</span>
                    </div>
                    <span class="text-xl font-black tracking-tighter">PAS<span
                            class="text-emerald-500">ADMIN</span></span>
                </div>
            </div>

            <nav class="flex-1 px-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-emerald-400' : '' }}">
                    <span class="text-xl">📊</span> Dashboard
                </a>
                <a href="{{ route('admin.pas') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 transition-colors {{ request()->routeIs('admin.pas') ? 'bg-slate-800 text-emerald-400' : '' }}">
                    <span class="text-xl">👨‍💼</span> Productores
                </a>
                <a href="{{ route('admin.opportunities') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 transition-colors {{ request()->routeIs('admin.opportunities') ? 'bg-slate-800 text-emerald-400' : '' }}">
                    <span class="text-xl">🎯</span> Oportunidades
                </a>
            </nav>

            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="w-full flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-red-500/10 hover:text-red-400 transition-colors">
                        <span>🚪</span> Salir
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col">
            <header
                class="h-16 border-b border-slate-800 flex items-center justify-between px-8 bg-[#020617]/50 backdrop-blur-md sticky top-0 z-10">
                <h1 class="font-bold text-slate-400 uppercase tracking-widest text-sm">@yield('title', 'Admin Panel')
                </h1>
                <div class="flex items-center gap-4">
                    <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                    <span class="text-xs font-bold text-slate-500 tracking-tighter">SISTEMA ONLINE</span>
                </div>
            </header>

            <div class="p-8">
                {{ $slot ?? '' }}
                @yield('content')
            </div>
        </main>
    </div>

    @livewireScripts
</body>

</html>