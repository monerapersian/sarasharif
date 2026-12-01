<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'پنل مدیریت')
    </title>

    <!-- Styles & Tailwind Scripts -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FAF8F4] text-gray-800 pb-24 lg:pb-0">

    <!-- Desktop Admin Sidebar -->
    <aside id="sidebar"
        class="hidden lg:flex fixed top-0 right-0 h-screen w-72 bg-[#FAF8F4] border-l border-[#ebc9a270] flex-col transition-all duration-300 z-50">

        <!-- Header -->
        <div class="flex items-center justify-between h-20 px-6 border-b border-[#ebc9a270]">

            <div id="logoArea" class="overflow-hidden transition-all duration-300">

                <h2 class="text-2xl font-black text-[#0f4c3a] whitespace-nowrap">
                    سارا شریف
                </h2>

                <p class="text-xs text-[#a67c52] whitespace-nowrap">
                    پنل مدیریت
                </p>

            </div>

            <button id="toggleSidebar"
                class="w-10 h-10 rounded-xl bg-white border border-[#ebc9a270] hover:bg-[#0f4c3a] hover:text-white transition flex items-center justify-center flex-shrink-0">

                <i id="toggleIcon" data-lucide="panel-right-close" class="w-5 h-5"></i>

            </button>

        </div>

        <!-- Menu -->
        <nav class="flex-1 overflow-y-auto px-3 py-5">

            <ul class="space-y-2">

                <!-- Dashboard -->
                <li>

                    <a href="{{ route('admin.dashboard') }}"
                        class="group flex items-center gap-4 rounded-2xl px-4 py-3 transition
                        {{ request()->routeIs('admin.dashboard') ? 'bg-[#0f4c3a] text-white' : 'hover:bg-white hover:text-[#0f4c3a]' }}">

                        <i data-lucide="layout-dashboard" class="w-6 h-6 shrink-0"></i>

                        <span class="menu-text whitespace-nowrap">
                            داشبورد
                        </span>

                    </a>

                </li>

                <!-- Articles -->
                <li>

                    <a href="{{ route('admin.posts.index') }}"
                        class="group flex items-center gap-4 rounded-2xl px-4 py-3 transition
                        {{ request()->routeIs('admin.posts.*') ? 'bg-[#0f4c3a] text-white' : 'hover:bg-white hover:text-[#0f4c3a]' }}">

                        <i data-lucide="newspaper" class="w-6 h-6 shrink-0"></i>

                        <span class="menu-text whitespace-nowrap">
                            مقالات
                        </span>

                        <span class="menu-badge mr-auto text-xs bg-[#ebc9a270] text-[#0f4c3a] px-2 py-1 rounded-full">
                            {{ \App\Models\Post::count() }}
                        </span>

                    </a>

                </li>

                <!-- FAQ -->
                <li>

                    <a href="{{ route('admin.faqs.index') }}"
                        class="group flex items-center gap-4 rounded-2xl px-4 py-3 transition
                        {{ request()->routeIs('admin.faqs.*') ? 'bg-[#0f4c3a] text-white' : 'hover:bg-white hover:text-[#0f4c3a]' }}">

                        <i data-lucide="circle-help" class="w-6 h-6 shrink-0"></i>

                        <span class="menu-text whitespace-nowrap">
                            سوالات متداول
                        </span>

                    </a>

                </li>

                <!-- Sara Information -->
                <li>

                    <a href="{{ route('admin.sara-information.edit') }}"
                        class="group flex items-center gap-4 rounded-2xl px-4 py-3 transition
                        {{ request()->routeIs('admin.sara-information.*') ? 'bg-[#0f4c3a] text-white' : 'hover:bg-white hover:text-[#0f4c3a]' }}">

                        <i data-lucide="user-round" class="w-6 h-6 shrink-0"></i>

                        <span class="menu-text whitespace-nowrap">
                            اطلاعات سارا
                        </span>

                    </a>

                </li>

                <!-- Contact Messages -->
                <li>

                    <a href="{{ route('admin.contact-messages.index') }}"
                        class="group flex items-center gap-4 rounded-2xl px-4 py-3 transition
                        {{ request()->routeIs('admin.contact-messages.*') ? 'bg-[#0f4c3a] text-white' : 'hover:bg-white hover:text-[#0f4c3a]' }}">

                        <i data-lucide="mail-search" class="w-6 h-6 shrink-0"></i>

                        <span class="menu-text whitespace-nowrap">
                            پیام های تماس
                        </span>

                        <span class="menu-badge mr-auto text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full">
                            {{ \App\Models\ContactMessage::where('is_read', false)->count() }}
                        </span>

                    </a>

                </li>

            </ul>

        </nav>

        <!-- Footer -->
        <div class="border-t border-[#ebc9a270] p-3">

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                    class="w-full flex items-center gap-4 rounded-2xl px-4 py-3 text-red-500 hover:bg-red-50 transition">

                    <i data-lucide="log-out" class="w-6 h-6 shrink-0"></i>

                    <span class="menu-text whitespace-nowrap">
                        خروج
                    </span>

                </button>

            </form>

        </div>

    </aside>
    <!-- ./Desktop Admin Sidebar -->


    <!-- Main Content -->
    <main id="mainContent" class="mr-0 lg:mr-72 transition-all duration-300">

        <x-admin.alert />

        @yield('content')

    </main>


    <!-- Mobile Bottom Navigation -->
    <nav
        class="lg:hidden fixed bottom-0 left-0 right-0 z-[60] px-2 pt-3 pb-[env(safe-area-inset-bottom)]">

        <div
            class="flex items-end w-full bg-white/95 backdrop-blur-xl border border-gray-200/80 shadow-[0_-5px_25px_rgba(15,76,58,0.10)] rounded-2xl px-1 py-2">

            <!-- Articles -->
            <a href="{{ route('admin.posts.index') }}"
                class="flex-1 min-w-0 flex flex-col items-center justify-center gap-1 py-2 rounded-xl transition
                {{ request()->routeIs('admin.posts.*') ? 'text-[#0f4c3a] bg-[#0f4c3a]/10' : 'text-gray-500 hover:text-[#0f4c3a]' }}">

                <i data-lucide="newspaper" class="w-5 h-5 shrink-0"></i>

                <span class="text-[10px] font-semibold whitespace-nowrap">
                    مقالات
                </span>

            </a>

            <!-- FAQ -->
            <a href="{{ route('admin.faqs.index') }}"
                class="flex-1 min-w-0 flex flex-col items-center justify-center gap-1 py-2 rounded-xl transition
                {{ request()->routeIs('admin.faqs.*') ? 'text-[#0f4c3a] bg-[#0f4c3a]/10' : 'text-gray-500 hover:text-[#0f4c3a]' }}">

                <i data-lucide="circle-help" class="w-5 h-5 shrink-0"></i>

                <span class="text-[10px] font-semibold whitespace-nowrap">
                    سوالات
                </span>

            </a>

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
                class="flex-1 min-w-0 flex flex-col items-center justify-center gap-1 -mt-5">

                <span
                    class="w-12 h-12 flex items-center justify-center rounded-2xl bg-[#0f4c3a] text-white shadow-[0_5px_15px_rgba(15,76,58,0.30)] border-4 border-white transition hover:bg-[#0b3d2e] hover:scale-105
                    {{ request()->routeIs('admin.dashboard') ? 'ring-2 ring-[#a67c52]/50' : '' }}">

                    <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>

                </span>

                <span class="text-[10px] font-bold text-[#0f4c3a] whitespace-nowrap mt-1">
                    داشبورد
                </span>

            </a>

            <!-- Sara Information -->
            <a href="{{ route('admin.sara-information.edit') }}"
                class="flex-1 min-w-0 flex flex-col items-center justify-center gap-1 py-2 rounded-xl transition
                {{ request()->routeIs('admin.sara-information.*') ? 'text-[#0f4c3a] bg-[#0f4c3a]/10' : 'text-gray-500 hover:text-[#0f4c3a]' }}">

                <i data-lucide="user-round" class="w-5 h-5 shrink-0"></i>

                <span class="text-[10px] font-semibold whitespace-nowrap">
                    اطلاعات
                </span>

            </a>

            <!-- Contact Messages -->
            <a href="{{ route('admin.contact-messages.index') }}"
                class="relative flex-1 min-w-0 flex flex-col items-center justify-center gap-1 py-2 rounded-xl transition
                {{ request()->routeIs('admin.contact-messages.*') ? 'text-[#0f4c3a] bg-[#0f4c3a]/10' : 'text-gray-500 hover:text-[#0f4c3a]' }}">

                <i data-lucide="mail-search" class="w-5 h-5 shrink-0"></i>

                <span class="text-[10px] font-semibold whitespace-nowrap">
                    پیام‌ها
                </span>

                @php
                    $unreadMessages = \App\Models\ContactMessage::where('is_read', false)->count();
                @endphp

                @if($unreadMessages > 0)
                    <span
                        class="absolute top-0 right-1/2 translate-x-4 -translate-y-1 text-[9px] min-w-4 h-4 px-1 rounded-full bg-red-500 text-white flex items-center justify-center">
                        {{ $unreadMessages > 99 ? '99+' : $unreadMessages }}
                    </span>
                @endif

            </a>

        </div>

    </nav>
    <!-- ./Mobile Bottom Navigation -->


    <!-- Scripts -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        lucide.createIcons();

        const sidebar = document.getElementById("sidebar");
        const main = document.getElementById("mainContent");
        const toggle = document.getElementById("toggleSidebar");
        const icon = document.getElementById("toggleIcon");

        const menuTexts = document.querySelectorAll(".menu-text");
        const menuBadges = document.querySelectorAll(".menu-badge");
        const menuLinks = document.querySelectorAll("#sidebar nav a,#sidebar .border-t a");
        const logoArea = document.getElementById("logoArea");

        function collapseSidebar() {

            sidebar.classList.remove("w-72");
            sidebar.classList.add("w-20");

            menuTexts.forEach(el => el.classList.add("hidden"));
            menuBadges.forEach(el => el.classList.add("hidden"));

            logoArea.classList.add("hidden");

            menuLinks.forEach(el => el.classList.add("justify-center"));

            icon.setAttribute("data-lucide", "panel-right-open");

            lucide.createIcons();
        }

        function expandSidebar() {

            sidebar.classList.remove("w-20");
            sidebar.classList.add("w-72");

            menuTexts.forEach(el => el.classList.remove("hidden"));
            menuBadges.forEach(el => el.classList.remove("hidden"));

            logoArea.classList.remove("hidden");

            menuLinks.forEach(el => el.classList.remove("justify-center"));

            icon.setAttribute("data-lucide", "panel-right-close");

            lucide.createIcons();
        }

        function checkScreen() {

            if (window.innerWidth >= 1024) {

                expandSidebar();

                main.classList.remove("mr-20");
                main.classList.add("mr-72");

            } else {

                main.classList.remove("mr-20", "mr-72");
                main.classList.add("mr-0");

            }
        }

        checkScreen();

        let isDesktop = window.innerWidth >= 1024;

        window.addEventListener("resize", () => {

            const desktop = window.innerWidth >= 1024;

            if (desktop !== isDesktop) {

                isDesktop = desktop;

                checkScreen();

            }

        });

        toggle.addEventListener("click", () => {

            if (sidebar.classList.contains("w-72")) {

                collapseSidebar();

                main.classList.remove("mr-72");
                main.classList.add("mr-20");

            } else {

                expandSidebar();

                main.classList.remove("mr-20");
                main.classList.add("mr-72");

            }

        });
    </script>

</body>

</html>