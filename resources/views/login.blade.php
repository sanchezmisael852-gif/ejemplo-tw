<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | Misael Sánchez</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .pink-glow { text-shadow: 0 0 10px rgba(236, 72, 153, 0.5); }
    </style>
</head>
<body class="bg-black text-white font-sans"> 
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="bg-zinc-900 p-8 rounded-2xl shadow-[0_0_20px_rgba(236,72,153,0.2)] w-full max-w-md border border-zinc-800">
            
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold">
                    Iniciar <span class="text-pink-500 pink-glow">Sesión</span>
                </h1>
                <p class="text-gray-400 mt-2">Acceso al panel de Misael Sánchez</p>
            </div>

            <!-- Mostrar mensajes de éxito (como logout exitoso) -->
            @if (session('status'))
                <div class="bg-green-900/40 border border-green-500 text-green-200 px-4 py-3 rounded-lg mb-6 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Mostrar errores generales del login -->
            @if ($errors->any())
                <div class="bg-red-900/40 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-6 text-sm">
                    <ul class="list-disc list-inside text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf 
                
                <!-- Correo Electrónico -->
                <div>
                    <label class="block text-pink-400 text-sm font-semibold mb-2">Correo Electrónico</label>
                    <input name="email" type="email" value="{{ old('email') }}"
                        class="w-full bg-black border @error('email') border-red-500 @else border-zinc-700 @enderror text-white p-3 rounded-lg focus:outline-none focus:border-pink-500 transition duration-200" 
                        placeholder="ejemplo@correo.com" required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Contraseña -->
                <div>
                    <label class="block text-pink-400 text-sm font-semibold mb-2">Contraseña</label>
                    <input name="password" type="password" 
                        class="w-full bg-black border @error('password') border-red-500 @else border-zinc-700 @enderror text-white p-3 rounded-lg focus:outline-none focus:border-pink-500 transition duration-200" 
                        placeholder="••••••••" required>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Recordarme -->
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" 
                        class="h-4 w-4 rounded bg-black border-zinc-700 text-pink-600 focus:ring-pink-500 focus:ring-offset-0 focus:ring-1">
                    <label for="remember" class="ml-2 block text-sm text-zinc-400 select-none">Recordarme en este dispositivo</label>
                </div>
                
                <!-- Botón de Iniciar Sesión -->
                <button type="submit" 
                    class="w-full bg-pink-600 hover:bg-pink-500 text-white font-bold py-3 rounded-lg shadow-[0_0_15px_rgba(236,72,153,0.4)] transform hover:-translate-y-1 transition duration-200 uppercase tracking-wider">
                    Entrar al Sistema
                </button>
            </form>

            <div class="mt-6 text-center space-y-3 flex flex-col">
                <a href="{{ route('register') }}" class="text-sm text-zinc-400 hover:text-pink-400 transition">
                    ¿No tienes una cuenta? <span class="text-pink-500 font-semibold underline">Regístrate aquí</span>
                </a>
                <a href="/yair" class="text-xs text-zinc-600 hover:text-pink-500 transition">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>
            
        </div>
    </div>
</body>
</html>