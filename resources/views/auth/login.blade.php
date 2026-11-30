<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Colegio Virgen Asunta</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-4xl w-full grid grid-cols-1 md:grid-cols-2">
        <!-- Lado Izquierdo: Formulario -->
        <div class="p-8 md:p-12 flex flex-col justify-center">
            <div class="flex items-center gap-3 mb-8">
                <img src="/images/logo.jpg" alt="Logo" class="w-12 h-12 object-contain">
                <div>
                    <h2 class="font-bold text-slate-800 text-lg leading-tight">Colegio<br>Virgen Asunta</h2>
                    <p class="text-xs text-slate-500">Formación integral para un mejor futuro</p>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-slate-800 mb-2">Bienvenido al sistema de matrícula</h1>
            <p class="text-sm text-slate-500 mb-6">Ingresa con tu usuario y contraseña para continuar.</p>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div class="relative">
                    <i data-lucide="user" class="w-5 h-5 text-slate-400 absolute left-3 top-3"></i>
                    <input type="text" name="email" placeholder="Usuario" required class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-600">
                </div>

                <div class="relative">
                    <i data-lucide="lock" class="w-5 h-5 text-slate-400 absolute left-3 top-3"></i>
                    <input type="password" name="password" placeholder="Contraseña" required class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-600">
                </div>

                <div class="text-left">
                    <a href="#" class="text-xs text-blue-600 hover:underline">¿Olvidaste tu contraseña?</a>
                </div>

                <button type="submit" class="w-full bg-[#0056D2] hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition cursor-pointer">
                    Iniciar sesión
                </button>
            </form>
        </div>

        <!-- Lado Derecho: Foto del Colegio -->
        <div class="hidden md:block relative bg-blue-900">
            <img src="/images/Estudiante.jpg" class="w-full h-full object-cover">
        </div>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>