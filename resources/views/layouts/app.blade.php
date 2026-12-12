<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Customer Management') — Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Poppins', system-ui, sans-serif; }
        #sidebar { transition: width .2s ease; }
        #sidebar .nav-label, #sidebar .brand-text, #sidebar .group-label { transition: opacity .15s ease; }
        #sidebar.collapsed { width: 4.5rem; }
        #sidebar.collapsed .nav-label, #sidebar.collapsed .brand-text,
        #sidebar.collapsed .group-label, #sidebar.collapsed .user-meta,
        #sidebar.collapsed .nav-badge { display: none; }
        #sidebar.collapsed .nav-link { justify-content: center; }
    </style>
</head>
<body class="bg-zinc-100 text-zinc-900 antialiased">
<div class="flex min-h-screen">

    <!-- ===== Sidebar (adaptasi admin Simpul Negeri, aksen kuning -> biru) ===== -->
    <aside id="sidebar" class="w-64 shrink-0 bg-white border-r border-zinc-200 flex flex-col min-h-screen sticky top-0 h-screen">
        <!-- Brand -->
        <div class="flex items-center gap-3 px-4 h-16 border-b border-zinc-200">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-white text-lg font-bold">C</div>
            <div class="brand-text leading-tight">
                <p class="truncate text-sm font-semibold">Customer Management</p>
                <p class="truncate text-xs text-zinc-500">Admin Panel</p>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
            <div>
                <p class="group-label px-3 mb-1 text-[11px] font-medium uppercase tracking-wider text-zinc-400">Utama</p>
                <a href="{{ route('customers.index') }}"
                   class="nav-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('customers.index') ? 'bg-blue-100 text-blue-900' : 'text-zinc-600 hover:bg-zinc-100' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span class="nav-label">Dashboard</span>
                </a>
            </div>
            <div>
                <p class="group-label px-3 mb-1 text-[11px] font-medium uppercase tracking-wider text-zinc-400">Manajemen</p>
                <a href="{{ route('customers.index') }}"
                   class="nav-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('customers.show', 'customers.edit') ? 'bg-blue-100 text-blue-900' : 'text-zinc-600 hover:bg-zinc-100' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a3 3 0 11-3-3"/></svg>
                    <span class="nav-label">Customer</span>
                </a>
                <a href="{{ route('customers.create') }}"
                   class="nav-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('customers.create') ? 'bg-blue-100 text-blue-900' : 'text-zinc-600 hover:bg-zinc-100' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span class="nav-label">Tambah Customer</span>
                </a>
            </div>
        </nav>

        <!-- User footer -->
        <div class="border-t border-zinc-200 p-3">
            <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-white text-xs font-semibold">AD</div>
                <div class="user-meta leading-tight min-w-0">
                    <p class="truncate text-sm font-medium">Administrator</p>
                    <p class="truncate text-xs text-zinc-500">admin@localhost</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- ===== Main ===== -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header + breadcrumb -->
        <header class="flex h-12 shrink-0 items-center gap-2 border-b border-zinc-200 bg-white px-4 sticky top-0 z-10">
            <button id="sidebarToggle" class="rounded-md p-1.5 text-zinc-600 hover:bg-zinc-100" title="Tutup/buka sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="h-4 w-px bg-zinc-200"></div>
            <nav class="text-sm text-zinc-500 flex items-center gap-1.5 min-w-0">
                @yield('breadcrumb')
            </nav>
        </header>

        <!-- Content -->
        <main class="flex-1 p-6 lg:p-8">
            <div class="mx-auto max-w-6xl">
                @yield('content')
            </div>
        </main>
    </div>
</div>

<script>
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('collapsed');
    });
</script>
@yield('scripts')
</body>
</html>
