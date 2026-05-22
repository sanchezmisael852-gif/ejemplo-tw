<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio | Misael Sánchez</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .pink-glow { text-shadow: 0 0 12px rgba(236, 72, 153, 0.6); }
        .pink-border-glow { box-shadow: 0 0 20px rgba(236, 72, 153, 0.15); }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-black text-white font-sans overflow-x-hidden selection:bg-pink-500 selection:text-white">

    <!-- Navbar Fija (Sticky Glassmorphism) -->
    <nav class="fixed w-full z-50 bg-black/85 backdrop-blur-lg border-b border-zinc-800 transition duration-300">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <span class="text-2xl font-black text-pink-500 pink-glow italic tracking-tighter">MS</span>
                <span class="text-zinc-600">|</span>
                <span class="text-zinc-400 text-xs hidden sm:inline">Hola, <span class="text-pink-400 font-semibold">{{ auth()->user()->name }}</span></span>
            </div>
            
            <div class="flex items-center gap-8 text-sm font-semibold tracking-widest uppercase">
                <div class="hidden md:flex space-x-8">
                    <a href="#inicio" class="hover:text-pink-500 transition duration-200">Inicio</a>
                    <a href="#sobre-mi" class="hover:text-pink-500 transition duration-200">Sobre mí</a>
                    <a href="#proyectos" class="hover:text-pink-500 transition duration-200">Proyectos</a>
                    <a href="#contacto" class="hover:text-pink-500 transition duration-200">Contacto</a>
                </div>
                
                <!-- Botón de Cierre de Sesión Seguro (POST) -->
                <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                    @csrf
                    <button type="submit" 
                        class="text-pink-500 border border-pink-500/40 px-4 py-1.5 rounded-full hover:bg-pink-500 hover:text-white transition duration-300 text-xs font-bold tracking-wider">
                        Salir
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Alertas Flash -->
    @if (session('success'))
        <div class="fixed bottom-6 right-6 z-50 animate-bounce">
            <div class="bg-zinc-900 border border-pink-500 text-white px-6 py-4 rounded-2xl shadow-[0_0_20px_rgba(236,72,153,0.3)] flex items-center gap-3">
                <span class="w-2.5 h-2.5 bg-green-500 rounded-full inline-block animate-ping"></span>
                <p class="text-sm font-semibold">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- SECCIÓN INICIO -->
    <section id="inicio" class="min-h-screen flex items-center justify-center pt-24 relative overflow-hidden">
        <!-- Elemento de fondo decorativo -->
        <div class="absolute w-[400px] h-[400px] bg-pink-500/10 rounded-full filter blur-[100px] -top-20 -left-20"></div>
        <div class="absolute w-[500px] h-[500px] bg-pink-500/5 rounded-full filter blur-[150px] -bottom-20 -right-20"></div>

        <div class="text-center px-4 z-10 max-w-4xl">
            <span class="text-pink-500 text-xs font-bold tracking-[0.3em] uppercase block mb-4 animate-pulse">Desarrollador Fullstack</span>
            <h1 class="text-6xl md:text-8xl font-black mb-6 tracking-tight leading-none">
                MISAEL <span class="text-pink-500 pink-glow block sm:inline">SÁNCHEZ</span>
            </h1>
            <p class="text-lg md:text-xl text-zinc-400 mb-10 max-w-2xl mx-auto leading-relaxed">
                Especializado en el ecosistema <span class="text-white border-b-2 border-pink-500 pb-1">Laravel & PHP</span>. 
                Construyendo arquitecturas sólidas, APIs optimizadas y experiencias interactivas modernas.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#proyectos" class="bg-pink-600 hover:bg-pink-500 text-white font-bold px-8 py-4 rounded-full transition transform hover:scale-105 shadow-[0_0_20px_rgba(236,72,153,0.4)]">
                    Explorar Proyectos
                </a>
                <a href="#contacto" class="border border-zinc-700 hover:border-pink-500 hover:bg-zinc-950 text-white font-bold px-8 py-4 rounded-full transition">
                    Contáctame
                </a>
            </div>
        </div>
    </section>

    <!-- SECCIÓN SOBRE MÍ -->
    <section id="sobre-mi" class="py-32 bg-zinc-950/70 border-t border-zinc-900">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid md:grid-cols-12 gap-12 items-center">
                <!-- Columna de texto -->
                <div class="md:col-span-7">
                    <h2 class="text-3xl font-black mb-6 border-l-4 border-pink-500 pl-4 uppercase tracking-wider">
                        Sobre <span class="text-pink-500">Mí</span>
                    </h2>
                    <p class="text-zinc-300 text-lg mb-6 leading-relaxed">
                        ¡Hola! Soy Misael Sánchez, un desarrollador apasionado por crear sistemas lógicos eficientes e interfaces limpias. Me enfoco en resolver problemas complejos mediante código limpio, aplicando las mejores prácticas y arquitecturas robustas.
                    </p>
                    <p class="text-zinc-400 text-base mb-8 leading-relaxed">
                        Tengo experiencia integrando pasarelas de pago, diseñando bases de datos relacionales seguras y optimizando el rendimiento de aplicaciones PHP. Mi objetivo principal es transformar requerimientos técnicos en productos digitales excepcionales.
                    </p>
                    
                    <div class="flex gap-4 items-center">
                        <div class="w-12 h-12 bg-pink-500/10 rounded-full flex items-center justify-center border border-pink-500/20">
                            <svg class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-white">Desarrollo Seguro</h4>
                            <p class="text-sm text-zinc-500">Sesiones, cifrado y hashing implementados con estándares modernos.</p>
                        </div>
                    </div>
                </div>

                <!-- Columna de Habilidades (Skills) -->
                <div class="md:col-span-5 bg-zinc-900 p-8 rounded-2xl border border-zinc-800 pink-border-glow">
                    <h3 class="font-black text-xl mb-6 text-pink-500 uppercase tracking-widest">Habilidades Clave</h3>
                    
                    <div class="space-y-6">
                        <!-- Backend -->
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-2">
                                <span>Backend (PHP / Laravel)</span>
                                <span class="text-pink-500">95%</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-pink-500 h-full w-[95%] rounded-full shadow-[0_0_10px_rgba(236,72,153,0.5)]"></div>
                            </div>
                        </div>

                        <!-- Frontend -->
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-2">
                                <span>Frontend (Tailwind / JS / Blade)</span>
                                <span class="text-pink-500">85%</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-pink-500 h-full w-[85%] rounded-full shadow-[0_0_10px_rgba(236,72,153,0.5)]"></div>
                            </div>
                        </div>

                        <!-- Bases de Datos -->
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-2">
                                <span>Bases de datos (MySQL / PostgreSQL)</span>
                                <span class="text-pink-500">90%</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-pink-500 h-full w-[90%] rounded-full shadow-[0_0_10px_rgba(236,72,153,0.5)]"></div>
                            </div>
                        </div>

                        <!-- DevOps / Git -->
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-2">
                                <span>DevOps & Git Control</span>
                                <span class="text-pink-500">80%</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-pink-500 h-full w-[80%] rounded-full shadow-[0_0_10px_rgba(236,72,153,0.5)]"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECCIÓN PROYECTOS -->
    <section id="proyectos" class="py-32 border-t border-zinc-900">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16">
                <div>
                    <h2 class="text-3xl font-black border-l-4 border-pink-500 pl-4 uppercase tracking-wider">
                        Proyectos <span class="text-pink-500">Destacados</span>
                    </h2>
                    <p class="text-zinc-500 mt-2">Una pequeña muestra de mis desarrollos recientes</p>
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Proyecto 1 -->
                <div class="group relative overflow-hidden rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-pink-500/50 transition duration-300 flex flex-col justify-between h-[360px] p-8 shadow-lg">
                    <div>
                        <span class="text-pink-500 text-xs font-bold tracking-widest uppercase">Sistema ERP</span>
                        <h3 class="text-2xl font-black mt-2 mb-4 group-hover:text-pink-400 transition">Gestión de Inventarios</h3>
                        <p class="text-zinc-400 leading-relaxed">Permite el control total de stock, ventas, clientes e informes en tiempo real. Desarrollado en Laravel con una base de datos MySQL estructurada.</p>
                    </div>
                    <a href="#" class="text-white font-bold hover:text-pink-500 flex items-center transition mt-6">
                        Explorar Proyecto 
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1.5 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

                <!-- Proyecto 2 -->
                <div class="group relative overflow-hidden rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-pink-500/50 transition duration-300 flex flex-col justify-between h-[360px] p-8 shadow-lg">
                    <div>
                        <span class="text-pink-500 text-xs font-bold tracking-widest uppercase">E-Commerce</span>
                        <h3 class="text-2xl font-black mt-2 mb-4 group-hover:text-pink-400 transition">Tienda Online de Tecnología</h3>
                        <p class="text-zinc-400 leading-relaxed">Plataforma robusta con carrito de compras, pasarela de pagos integrada, gestión de órdenes de entrega y un panel de administración interactivo.</p>
                    </div>
                    <a href="#" class="text-white font-bold hover:text-pink-500 flex items-center transition mt-6">
                        Explorar Proyecto 
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1.5 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- SECCIÓN CONTACTO -->
    <section id="contacto" class="py-32 bg-zinc-950/70 border-t border-zinc-900">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-black uppercase tracking-wider">
                    Ponte en <span class="text-pink-500 pink-glow">Contacto</span>
                </h2>
                <p class="text-zinc-500 mt-2">¿Tienes una idea o proyecto en mente? Hablemos.</p>
            </div>

            <div class="bg-zinc-900 p-8 rounded-2xl border border-zinc-800 pink-border-glow">
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('¡Gracias por tu mensaje! (Esta es una demostración)');" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Nombre -->
                        <div>
                            <label class="block text-pink-400 text-sm font-semibold mb-2">Tu Nombre</label>
                            <input type="text" required
                                class="w-full bg-black border border-zinc-700 text-white p-3 rounded-lg focus:outline-none focus:border-pink-500 transition duration-200" 
                                placeholder="Ingresa tu nombre">
                        </div>
                        
                        <!-- Correo -->
                        <div>
                            <label class="block text-pink-400 text-sm font-semibold mb-2">Tu Correo</label>
                            <input type="email" required
                                class="w-full bg-black border border-zinc-700 text-white p-3 rounded-lg focus:outline-none focus:border-pink-500 transition duration-200" 
                                placeholder="ejemplo@correo.com">
                        </div>
                    </div>

                    <!-- Mensaje -->
                    <div>
                        <label class="block text-pink-400 text-sm font-semibold mb-2">Mensaje</label>
                        <textarea rows="5" required
                            class="w-full bg-black border border-zinc-700 text-white p-3 rounded-lg focus:outline-none focus:border-pink-500 transition duration-200 resize-none" 
                            placeholder="Describe tu propuesta o comentario..."></textarea>
                    </div>

                    <!-- Botón de Envío -->
                    <button type="submit" 
                        class="w-full bg-pink-600 hover:bg-pink-500 text-white font-bold py-3.5 rounded-lg shadow-[0_0_15px_rgba(236,72,153,0.4)] transform hover:-translate-y-1 transition duration-200 uppercase tracking-wider">
                        Enviar Mensaje
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-12 border-t border-zinc-900 text-center">
        <p class="text-zinc-500 text-sm">
            © 2026 <span class="text-pink-500">Misael Sánchez</span>. Todos los derechos reservados.
        </p>
    </footer>

</body>
</html>
