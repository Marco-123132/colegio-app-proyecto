<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colegio Virgen Asunta</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Alpine.js (en caso no esté importado en resources/js/app.js) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen relative">

        <!-- FONDO OSCURO (OVERLAY) AL ABRIR MENÚ EN CELULAR -->
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden"
        ></div>

        <!-- SIDEBAR RESPONSIVE -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0B3568] text-white flex flex-col justify-between shrink-0 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto"
        >
            <div>
                <div class="p-5 lg:p-6 flex items-center justify-between border-b border-blue-900/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg border-2 border-white flex items-center justify-center shrink-0 overflow-hidden bg-white">
                            <img src="/images/logo.jpg" alt="Logo" class="w-full h-full object-cover">
                        </div>
                        <div class="leading-tight">
                            <span class="block font-bold text-base">Colegio</span>
                            <span class="block font-semibold text-sm text-blue-100">Virgen Asunta</span>
                        </div>
                    </div>

                    <!-- BOTÓN CERRAR SIDEBAR (SOLO CELULAR) -->
                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="lg:hidden text-blue-200 hover:text-white p-1 rounded-lg focus:outline-none cursor-pointer"
                    >
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div @click="sidebarOpen = false">
                    @include('layouts.partials.menu')
                </div>
            </div>

            
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-100 px-4 sm:px-6 lg:px-8 py-3.5 lg:py-4 flex items-center justify-between gap-3 sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- BOTÓN HAMBURGUESA (SOLO CELULAR / TABLET) -->
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden p-2 -ml-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg focus:outline-none cursor-pointer"
                        aria-label="Abrir menú"
                    >
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>

                    <div class="truncate">
                        <h1 class="text-lg sm:text-xl lg:text-2xl font-bold text-slate-800 truncate">
                            @yield('titulo')
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 truncate">
                            @yield('subtitulo')
                        </p>
                    </div>
                </div>

                <!-- USUARIO Y CERRAR SESIÓN CON ALPINE -->
                <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                    <button type="button" class="p-1.5 text-slate-600 hover:text-slate-900 rounded-lg cursor-pointer">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                    </button>

                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button
                            type="button"
                            @click="userMenuOpen = !userMenuOpen"
                            @click.outside="userMenuOpen = false"
                            class="flex items-center gap-1.5 text-sm sm:text-base text-slate-800 hover:text-slate-600 font-medium focus:outline-none cursor-pointer"
                        >
                            <span class="hidden sm:inline">Marco Vigo</span>
                            <span class="sm:hidden w-8 h-8 rounded-full bg-[#0B3568] text-white text-xs font-bold flex items-center justify-center">
                                MV
                            </span>
                            <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="userMenuOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <div
                            x-show="userMenuOpen"
                            x-cloak
                            x-transition
                            class="absolute right-0 mt-2 w-44 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50"
                        >
                            <div class="px-4 py-2 border-b border-slate-100 sm:hidden">
                                <p class="text-xs font-semibold text-slate-800">Marco Vigo</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-slate-100 flex items-center gap-2 cursor-pointer">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    Cerrar sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-x-hidden">
                @yield('contenido')
            </main>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>