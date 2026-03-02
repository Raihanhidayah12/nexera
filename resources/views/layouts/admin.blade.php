<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - NEXERA')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#020617] text-white min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-950/90 border-r border-slate-800/80 min-h-screen px-4 py-6 flex flex-col">
        <div class="flex items-center gap-2 mb-8">
            <img src="/assets/logo.png" alt="NEXERA Logo" class="w-8 h-8 object-contain" loading="lazy" />
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">NEXERA</p>
                <p class="text-sm font-semibold">Admin Panel</p>
            </div>
        </div>

        <nav class="space-y-4 text-sm flex-1">
            <div class="space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white' : 'text-gray-300 hover:bg-slate-900 hover:text-white' }}">
                    <span>🏠</span>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="space-y-1" x-data="{ open: {{ request()->routeIs(
                'admin.cms.navbar',
                'admin.cms.hero',
                'admin.cms.features',
                'admin.cms.services',
                'admin.cms.projects',
                'admin.cms.testimonials',
                'admin.cms.contact',
                'admin.cms.footer',
                'admin.cms.whatsapp',
            ) ? 'true' : 'false' }} }">
                <p class="px-3 text-[11px] uppercase tracking-wide text-gray-500">Content</p>

                <div class="mt-1">
                    <button
                        @click="open = !open"
                        type="button"
                        class="w-full flex items-center justify-between px-3 py-2 text-gray-300 text-[13px] rounded-lg hover:bg-slate-900"
                    >
                        <div class="flex items-center gap-2">
                            <span>🧱</span>
                            <span class="font-medium">Website CMS</span>
                        </div>
                        <span x-show="open">▾</span>
                        <span x-show="!open">▸</span>
                    </button>

                    <div class="mt-1 pl-6 space-y-1" x-show="open" x-transition>
                        <a href="{{ route('admin.cms.navbar') }}"
                           class="block px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.cms.navbar') ? 'bg-slate-800 text-white' : 'text-gray-400 hover:bg-slate-900 hover:text-white' }}">
                            Navbar
                        </a>

                        <a href="{{ route('admin.cms.hero') }}"
                           class="block px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.cms.hero') ? 'bg-slate-800 text-white' : 'text-gray-400 hover:bg-slate-900 hover:text-white' }}">
                            Hero Section
                        </a>

                        <a href="{{ route('admin.cms.features') }}"
                           class="block px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.cms.features') ? 'bg-slate-800 text-white' : 'text-gray-400 hover:bg-slate-900 hover:text-white' }}">
                            Features
                        </a>

                        <a href="{{ route('admin.cms.services') }}"
                           class="block px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.cms.services') ? 'bg-slate-800 text-white' : 'text-gray-400 hover:bg-slate-900 hover:text-white' }}">
                            Services
                        </a>

                        <a href="{{ route('admin.cms.projects') }}"
                           class="block px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.cms.projects') ? 'bg-slate-800 text-white' : 'text-gray-400 hover:bg-slate-900 hover:text-white' }}">
                            Projects
                        </a>

                        <a href="{{ route('admin.cms.testimonials') }}"
                           class="block px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.cms.testimonials') ? 'bg-slate-800 text-white' : 'text-gray-400 hover:bg-slate-900 hover:text-white' }}">
                            Testimonials
                        </a>

                        <a href="{{ route('admin.cms.contact') }}"
                           class="block px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.cms.contact') ? 'bg-slate-800 text-white' : 'text-gray-400 hover:bg-slate-900 hover:text-white' }}">
                            Contact
                        </a>

                        <a href="{{ route('admin.cms.footer') }}"
                           class="block px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.cms.footer') ? 'bg-slate-800 text-white' : 'text-gray-400 hover:bg-slate-900 hover:text-white' }}">
                            Footer
                        </a>

                        <a href="{{ route('admin.cms.whatsapp') }}"
                           class="block px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.cms.whatsapp') ? 'bg-slate-800 text-white' : 'text-gray-400 hover:bg-slate-900 hover:text-white' }}">
                            WhatsApp Button
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button
                type="submit"
                class="w-full text-xs font-medium px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-gray-100"
            >
                Logout
            </button>
        </form>
    </aside>

    <!-- Main content -->
    <main class="flex-1 min-h-screen bg-slate-900/80">
        <div class="max-w-6xl mx-auto px-6 py-6">
            @yield('content')
        </div>
    </main>
</body>
</html>

