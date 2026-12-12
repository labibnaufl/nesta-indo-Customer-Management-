<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Customer Management') — Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-100 font-sans text-zinc-900 antialiased">
<div x-data="{ collapsed: false }" class="flex min-h-screen">

    <!-- ===== Sidebar (adaptasi admin Simpul Negeri, aksen kuning -> biru) ===== -->
    <aside :class="collapsed ? 'w-[4.5rem]' : 'w-64'"
        class="sticky top-0 flex h-screen min-h-screen w-64 shrink-0 flex-col border-r border-zinc-200 bg-white transition-all">
        <!-- Brand -->
        <div class="flex h-16 items-center gap-3 border-b border-zinc-200 px-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-lg font-bold text-white">C</div>
            <div x-show="!collapsed" class="leading-tight">
                <p class="truncate text-sm font-semibold">Customer Management</p>
                <p class="truncate text-xs text-zinc-500">Admin Panel</p>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-4">
            <x-layout.nav-group label="Utama">
                <x-layout.sidebar-link :href="route('customers.index')" :active="request()->routeIs('customers.index')">
                    <x-slot:icon>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    </x-slot:icon>
                    Dashboard
                </x-layout.sidebar-link>
            </x-layout.nav-group>

            <x-layout.nav-group label="Manajemen">
                <x-layout.sidebar-link :href="route('customers.index')" :active="request()->routeIs('customers.show', 'customers.edit')">
                    <x-slot:icon>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a3 3 0 11-3-3"/></svg>
                    </x-slot:icon>
                    Customer
                </x-layout.sidebar-link>
                <x-layout.sidebar-link :href="route('customers.create')" :active="request()->routeIs('customers.create')">
                    <x-slot:icon>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </x-slot:icon>
                    Tambah Customer
                </x-layout.sidebar-link>
            </x-layout.nav-group>
        </nav>

        <!-- User footer -->
        <div class="border-t border-zinc-200 p-3">
            <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-xs font-semibold text-white">AD</div>
                <div x-show="!collapsed" class="min-w-0 leading-tight">
                    <p class="truncate text-sm font-medium">Administrator</p>
                    <p class="truncate text-xs text-zinc-500">admin@localhost</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- ===== Main ===== -->
    <div class="flex min-w-0 flex-1 flex-col">
        <!-- Header + breadcrumb -->
        <header class="sticky top-0 z-10 flex h-12 shrink-0 items-center gap-2 border-b border-zinc-200 bg-white px-4">
            <button @click="collapsed = !collapsed" class="rounded-md p-1.5 text-zinc-600 hover:bg-zinc-100" title="Tutup/buka sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="h-4 w-px bg-zinc-200"></div>
            @yield('breadcrumb')
        </header>

        <!-- Content -->
        <main class="flex-1 p-6 lg:p-8">
            <div class="mx-auto max-w-6xl">
                @yield('content')
            </div>
        </main>
    </div>
</div>

@yield('scripts')
</body>
</html>
