<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro | Misael Sánchez</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .pink-glow { text-shadow: 0 0 10px rgba(236, 72, 153, 0.5); }
    </style>
</head>
<body class="bg-black text-white font-sans">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="bg-zinc-900 p-8 rounded-2xl shadow-[0_0_20px_rgba(236,72,153,0.2)] w-full max-w-md border border-zinc-800">
            
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold">
                    Crear <span class="text-pink-500 pink-glow">Cuenta</span>
                </h1>
                <p class="text-gray-400 mt-2">Regístrate para acceder al sistema</p>
            </div>

            <!-- Mostrar errores generales si los hay -->
            @if ($errors->any())
                <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-6 text-sm">
                    <p class="font-bold">Por favor corrige los siguientes errores:</p>
                    <ul class="list-disc list-inside mt-1 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-5">
                @csrf 
                
                <!-- Nombre Completo -->
                <div>
                    <label class="block text-pink-400 text-sm font-semibold mb-2">Nombre Completo</label>
                    <input name="name" type="text" value="{{ old('name') }}"
                        class="w-full bg-black border @error('name') border-red-500 @else border-zinc-700 @enderror text-white p-3 rounded-lg focus:outline-none focus:border-pink-500 transition duration-200" 
                        placeholder="Tu nombre completo" required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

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
                        placeholder="Mínimo 8 caracteres" required>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirmar Contraseña -->
                <div>
                    <label class="block text-pink-400 text-sm font-semibold mb-2">Confirmar Contraseña</label>
                    <input name="password_confirmation" type="password" 
                        class="w-full bg-black border border-zinc-700 text-white p-3 rounded-lg focus:outline-none focus:border-pink-500 transition duration-200" 
                        placeholder="Repite tu contraseña" required>
                </div>
                
                <!-- Botón de Envío -->
                <button type="submit" 
                    class="w-full bg-pink-600 hover:bg-pink-500 text-white font-bold py-3 rounded-lg shadow-[0_0_15px_rgba(236,72,153,0.4)] transform hover:-translate-y-1 transition duration-200 uppercase tracking-wider mt-2">
                    Crear Cuenta
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm text-zinc-500 hover:text-pink-400 transition">
                    ¿Ya tienes una cuenta? <span class="text-pink-500 font-semibold">Inicia Sesión</span>
                </a>
            </div>
            
        </div>
    </div>
</body>
</html>
