<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ShutStore') - Tienda Deportiva Premium</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('meta_description', 'Digitaliza tu pasión deportiva con ShutStore. Los mejores artículos, balones y calzado deportivo de alto rendimiento.')">
    
    <!-- Vite CSS and JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Smooth page transitions and styling utilities */
        .glass-panel {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.75) 0%, rgba(9, 14, 28, 0.85) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(99, 102, 241, 0.12);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        .glass-panel-hover:hover {
            border-color: rgba(34, 211, 238, 0.35);
            box-shadow: 0 10px 30px -5px rgba(34, 211, 238, 0.12), 0 0 20px 0 rgba(99, 102, 241, 0.08);
            transform: translateY(-3px);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .text-glow {
            text-shadow: 0 0 20px rgba(99, 102, 241, 0.6), 0 0 4px rgba(34, 211, 238, 0.3);
        }
        .text-glow-cyan {
            text-shadow: 0 0 20px rgba(34, 211, 238, 0.6), 0 0 4px rgba(34, 211, 238, 0.3);
        }
        .neon-border-glow {
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.15), inset 0 0 12px rgba(34, 211, 238, 0.05);
        }
        .scroll-smooth {
            scroll-behavior: smooth;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #090d16;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e1b4b;
            border-radius: 4px;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #312e81;
            border-color: rgba(34, 211, 238, 0.4);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#030712] text-slate-100 flex flex-col min-h-screen font-sans antialiased scroll-smooth">

    <!-- Glowing Background Spotlights (Professional HSL gradients) -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[30%] -left-[20%] w-[70%] h-[70%] rounded-full bg-indigo-600/15 blur-[130px] animate-pulse" style="animation-duration: 8s;"></div>
        <div class="absolute top-[40%] -right-[15%] w-[50%] h-[60%] rounded-full bg-purple-600/10 blur-[130px] animate-pulse" style="animation-duration: 12s;"></div>
        <div class="absolute -bottom-[20%] left-[10%] w-[60%] h-[60%] rounded-full bg-cyan-500/12 blur-[130px] animate-pulse" style="animation-duration: 10s;"></div>
    </div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 w-full backdrop-blur-xl bg-[#030712]/80 border-b border-indigo-500/10 shadow-lg shadow-indigo-950/20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 via-purple-500 to-cyan-400 flex items-center justify-center text-white font-black text-xl shadow-lg group-hover:scale-105 transition-transform duration-300 shadow-indigo-500/20">
                            S
                        </div>
                        <span class="text-2xl font-black tracking-wider bg-gradient-to-r from-white via-indigo-200 to-cyan-300 bg-clip-text text-transparent group-hover:text-glow transition-all duration-300">
                            SHUT<span class="text-cyan-400">STORE</span>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <nav class="hidden md:flex space-x-8 text-sm font-medium">
                    <a href="{{ url('/shop') }}" class="text-slate-300 hover:text-white transition-colors py-2 flex items-center gap-2 {{ Request::is('shop') ? 'text-white border-b-2 border-cyan-400' : '' }}">
                        <i class="fa-solid fa-store text-cyan-400 text-xs"></i> Catálogo
                    </a>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ url('/admin/dashboard') }}" class="text-slate-300 hover:text-white transition-colors py-2 flex items-center gap-2 {{ Request::is('admin/dashboard') ? 'text-white border-b-2 border-indigo-400' : '' }}">
                                <i class="fa-solid fa-chart-line text-indigo-400 text-xs"></i> Dashboard Admin
                            </a>
                            <a href="{{ url('/admin/products') }}" class="text-slate-300 hover:text-white transition-colors py-2 flex items-center gap-2 {{ Request::is('admin/products*') ? 'text-white border-b-2 border-indigo-400' : '' }}">
                                <i class="fa-solid fa-boxes-stacked text-indigo-400 text-xs"></i> Productos
                            </a>
                            <a href="{{ url('/admin/orders') }}" class="text-slate-300 hover:text-white transition-colors py-2 flex items-center gap-2 {{ Request::is('admin/orders*') ? 'text-white border-b-2 border-indigo-400' : '' }}">
                                <i class="fa-solid fa-receipt text-indigo-400 text-xs"></i> Pedidos
                            </a>
                        @else
                            <a href="{{ url('/shop/orders') }}" class="text-slate-300 hover:text-white transition-colors py-2 flex items-center gap-2 {{ Request::is('shop/orders') ? 'text-white border-b-2 border-cyan-400' : '' }}">
                                <i class="fa-solid fa-box-open text-cyan-400 text-xs"></i> Mis Pedidos
                            </a>
                        @endif
                    @endauth
                </nav>

                <!-- Action Actions: Cart & Auth Buttons -->
                <div class="hidden md:flex items-center space-x-6">
                    <!-- Cart Indicator -->
                    <a href="{{ url('/shop/cart') }}" class="relative p-2.5 text-slate-300 hover:text-white hover:bg-slate-900/60 rounded-xl transition-all border border-indigo-950/20 group">
                        <i class="fa-solid fa-cart-shopping text-lg group-hover:scale-105 transition-transform duration-200"></i>
                        <span id="cart-count-badge" class="absolute -top-1.5 -right-1.5 min-w-[20px] h-[20px] rounded-full bg-cyan-500 text-slate-950 font-bold text-[10px] flex items-center justify-center px-1 border-2 border-slate-950 shadow-md">
                            {{ count(session('cart', [])) }}
                        </span>
                    </a>

                    <!-- User Actions -->
                    @auth
                        <div class="flex items-center space-x-4">
                            <div class="flex flex-col text-right">
                                <span class="text-sm font-semibold text-white">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] text-indigo-400 uppercase tracking-widest font-bold">{{ auth()->user()->role }}</span>
                            </div>
                            
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="cursor-pointer bg-slate-900 border border-red-500/30 text-red-400 hover:bg-red-500 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold tracking-wide transition-all shadow-sm flex items-center gap-2">
                                    <i class="fa-solid fa-right-from-bracket"></i> Salir
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-900/60 px-4 py-2.5 rounded-xl border border-indigo-950/20 transition-all">
                                Ingresar
                            </a>
                            <a href="{{ route('register') }}" class="text-sm font-bold bg-gradient-to-r from-indigo-500 to-cyan-500 text-white hover:from-indigo-600 hover:to-cyan-600 px-5 py-2.5 rounded-xl shadow-lg hover:shadow-indigo-500/20 transform hover:-translate-y-0.5 transition-all">
                                Registrarse
                            </a>
                        </div>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center space-x-4">
                    <a href="{{ url('/shop/cart') }}" class="relative p-2 text-slate-300 hover:text-white rounded-lg">
                        <i class="fa-solid fa-cart-shopping text-lg"></i>
                        <span id="cart-count-badge-mobile" class="absolute -top-1 -right-1 min-w-[16px] h-[16px] rounded-full bg-cyan-500 text-slate-950 font-bold text-[9px] flex items-center justify-center">
                            {{ count(session('cart', [])) }}
                        </span>
                    </a>
                    
                    <button id="mobile-menu-btn" type="button" class="text-slate-400 hover:text-white focus:outline-none p-2 rounded-lg hover:bg-slate-950/80 transition-colors">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mobile Navigation Panel -->
        <div id="mobile-menu-panel" class="hidden md:hidden border-b border-indigo-950/40 bg-slate-950/95 backdrop-blur-xl">
            <div class="px-4 pt-2 pb-6 space-y-3">
                <a href="{{ url('/shop') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-900/60 font-medium">
                    <i class="fa-solid fa-store text-cyan-400 mr-2"></i> Catálogo
                </a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ url('/admin/dashboard') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-900/60 font-medium">
                            <i class="fa-solid fa-chart-line text-indigo-400 mr-2"></i> Dashboard Admin
                        </a>
                        <a href="{{ url('/admin/products') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-900/60 font-medium">
                            <i class="fa-solid fa-boxes-stacked text-indigo-400 mr-2"></i> Productos Admin
                        </a>
                        <a href="{{ url('/admin/orders') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-900/60 font-medium">
                            <i class="fa-solid fa-receipt text-indigo-400 mr-2"></i> Pedidos Admin
                        </a>
                    @else
                        <a href="{{ url('/shop/orders') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-900/60 font-medium">
                            <i class="fa-solid fa-box-open text-cyan-400 mr-2"></i> Mis Pedidos
                        </a>
                    @endif
                    <div class="pt-4 border-t border-slate-900 px-4 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-white">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-indigo-400 uppercase tracking-widest font-semibold">{{ auth()->user()->role }}</div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-red-500/20 text-red-400 border border-red-500/30 hover:bg-red-500 hover:text-white px-4 py-2 rounded-xl text-xs font-bold transition-all">
                                <i class="fa-solid fa-right-from-bracket mr-1"></i> Salir
                            </button>
                        </form>
                    </div>
                @else
                    <div class="pt-4 border-t border-slate-900 flex flex-col gap-2 px-2">
                        <a href="{{ route('login') }}" class="w-full text-center px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-900 border border-indigo-950/20 font-medium">
                            Ingresar
                        </a>
                        <a href="{{ route('register') }}" class="w-full text-center px-4 py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-cyan-500 text-white font-bold shadow-lg">
                            Registrarse
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow z-10 relative flex flex-col">
        
        <!-- Toast Status Messages -->
        @if(session('success') || session('error') || $errors->any())
            <div id="alert-container" class="container mx-auto px-4 mt-6 max-w-4xl relative z-50">
                @if(session('success'))
                    <div class="flex items-center justify-between p-4 mb-4 rounded-xl border border-emerald-500/20 bg-emerald-950/40 text-emerald-300 shadow-lg backdrop-blur-md animate-fade-in" role="alert">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>
                            <span class="text-sm font-medium">{{ session('success') }}</span>
                        </div>
                        <button type="button" class="text-emerald-400 hover:text-emerald-200 cursor-pointer" onclick="this.parentElement.remove()">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flex items-center justify-between p-4 mb-4 rounded-xl border border-red-500/20 bg-red-950/40 text-red-300 shadow-lg backdrop-blur-md animate-fade-in" role="alert">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-exclamation text-red-400 text-lg"></i>
                            <span class="text-sm font-medium">{{ session('error') }}</span>
                        </div>
                        <button type="button" class="text-red-400 hover:text-red-200 cursor-pointer" onclick="this.parentElement.remove()">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 mb-4 rounded-xl border border-amber-500/20 bg-amber-950/40 text-amber-300 shadow-lg backdrop-blur-md animate-fade-in" role="alert">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-triangle-exclamation text-amber-400 text-lg"></i>
                                <span class="text-sm font-semibold">Por favor corrige los siguientes errores:</span>
                            </div>
                            <button type="button" class="text-amber-400 hover:text-amber-200 cursor-pointer" onclick="this.parentElement.remove()">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-1 pl-7">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="z-10 relative bg-slate-950 border-t border-indigo-950/40 py-10 mt-auto">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-cyan-400 flex items-center justify-center text-white font-black text-base shadow">
                            S
                        </div>
                        <span class="text-lg font-black tracking-wider text-white">
                            SHUT<span class="text-cyan-400">STORE</span>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 max-w-sm leading-relaxed">
                        Tu tienda de deportes premium líder. Ofrecemos ropa, calzado y equipamiento de alta calidad y rendimiento para atletas profesionales y aficionados.
                    </p>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-slate-300 uppercase tracking-widest mb-4">Secciones</h3>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ url('/shop') }}" class="hover:text-white transition-colors">Catálogo Completo</a></li>
                        <li><a href="{{ url('/shop/cart') }}" class="hover:text-white transition-colors">Carrito de Compras</a></li>
                        @guest
                            <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Ingresar al Sistema</a></li>
                        @endguest
                    </ul>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-slate-300 uppercase tracking-widest mb-4">Examen Final</h3>
                    <p class="text-xs text-slate-400 mb-2">Diseño y Programación Web II</p>
                    <p class="text-xs text-slate-500 font-mono">Instituto Tecnológico CATEC</p>
                    <p class="text-[10px] text-cyan-400/70 mt-4 flex items-center gap-1">
                        <i class="fa-solid fa-code text-[8px]"></i> Desarrollado bajo Vibe Coding con Antigravity
                    </p>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-slate-900 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} ShutStore. Todos los derechos reservados.
            </div>
        </div>
    </footer>

    <!-- Mobile menu toggle script and notifications logic -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuBtn = document.getElementById('mobile-menu-btn');
            const menuPanel = document.getElementById('mobile-menu-panel');

            if (menuBtn && menuPanel) {
                menuBtn.addEventListener('click', () => {
                    menuPanel.classList.toggle('hidden');
                    const icon = menuBtn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-bars');
                        icon.classList.toggle('fa-xmark');
                    }
                });
            }

            // Auto-dismiss alerts after 5 seconds
            const alertContainer = document.getElementById('alert-container');
            if (alertContainer) {
                setTimeout(() => {
                    alertContainer.style.opacity = '0';
                    alertContainer.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => alertContainer.remove(), 500);
                }, 5000);
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>
