<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colegio Virgen Asunta</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <!-- SIDEBAR -->
        <aside class="w-64 bg-[#0B3568] text-white flex flex-col justify-between shrink-0">
            <div>
                <div class="p-6 flex items-center gap-3 border-b border-blue-900/50">
                    <div class="w-10 h-10 rounded-lg border-2 border-white flex items-center justify-center shrink-0 overflow-hidden">
                        <img src="/images/logo.jpg" alt="Logo">
                    </div>
                    <div class="leading-tight">
                        <span class="block font-bold text-base">Colegio</span>
                        <span class="block font-semibold text-sm text-blue-100">Virgen Asunta</span>
                    </div>
                </div>
                <div>
                    @include('layouts.partials.menu')
                </div>
            </div>

            <div class="p-4 border-t border-blue-900/50">
                <div class="flex items-center gap-3 px-2 py-2"></div>
            </div>
        </aside>

        <!-- CONTENIDO -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white border-b border-slate-100 px-8 py-4 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">@yield('titulo')</h1>
                    <p class="text-sm text-slate-500">@yield('subtitulo')</p>
                </div>

                <!-- USUARIO Y CERRAR SESIÓN -->
                <div class="flex items-center gap-4">
                    <i data-lucide="bell" class="w-5 h-5 text-slate-600 cursor-pointer"></i>

                    <div class="relative">
                        <button type="button" onclick="toggleUserMenu()" class="flex items-center gap-1.5 text-slate-800 hover:text-slate-600 font-medium focus:outline-none cursor-pointer">
                            <span>Marco Vigo</span>
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </button>

                        <div id="userMenu" class="hidden absolute right-0 mt-2 w-44 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50">
                            <a href="{{ url('/') }}" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-slate-100 flex items-center gap-2">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                Cerrar sesión
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-8">
                @yield('contenido')
            </main>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function toggleUserMenu() {
            document.getElementById('userMenu').classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const menu = document.getElementById('userMenu');
            const button = document.querySelector('button[onclick="toggleUserMenu()"]');
            if (!button.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
