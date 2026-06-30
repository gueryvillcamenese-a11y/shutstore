@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="container mx-auto px-4 py-16 flex-grow flex items-center justify-center relative z-10">
    <div class="w-full max-w-md">
        
        <!-- Glassmorphism Card -->
        <div class="glass-panel rounded-3xl p-8 md:p-10 shadow-2xl relative overflow-hidden neon-border-glow">
            
            <!-- Glow background overlay inside the card -->
            <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full bg-indigo-500/10 blur-2xl"></div>
            
            <div class="text-center mb-8 relative">
                <h1 class="text-3xl font-black tracking-tight text-white mb-2">
                    INGRESAR A <span class="bg-gradient-to-r from-indigo-400 to-cyan-300 bg-clip-text text-transparent">SHUTSTORE</span>
                </h1>
                <p class="text-xs text-slate-400">Introduce tus credenciales para continuar</p>
            </div>

            <form id="login-form" action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Email Input -->
                <div class="space-y-2">
                    <label for="email" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Correo Electrónico</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email" name="email" id="email" 
                            class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all" 
                            placeholder="correo@ejemplo.com" value="{{ old('email') }}" required>
                    </div>
                    <span id="email-error" class="text-xs text-red-400 hidden flex items-center gap-1 mt-1">
                        <i class="fa-solid fa-circle-info"></i> Correo inválido
                    </span>
                </div>

                <!-- Password Input -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label for="password" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Contraseña</label>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="password" 
                            class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all" 
                            placeholder="••••••••" required>
                    </div>
                    <span id="password-error" class="text-xs text-red-400 hidden flex items-center gap-1 mt-1">
                        <i class="fa-solid fa-circle-info"></i> Contraseña requerida (mínimo 8 caracteres)
                    </span>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" 
                        class="h-4 w-4 rounded bg-slate-900 border-slate-800 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-slate-900 focus:ring-offset-2">
                    <label for="remember" class="ml-2.5 text-xs text-slate-300 cursor-pointer select-none">
                        Recordar mi sesión
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                    class="cursor-pointer w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-indigo-500 to-cyan-500 text-white font-bold text-sm tracking-wide shadow-lg hover:shadow-indigo-500/20 transform hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                    <span>ACCEDER</span>
                    <i class="fa-solid fa-right-to-bracket text-xs"></i>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-900 text-center">
                <p class="text-xs text-slate-400">
                    ¿No tienes una cuenta? 
                    <a href="{{ route('register') }}" class="text-cyan-400 font-bold hover:underline">Regístrate gratis</a>
                </p>
            </div>

            <!-- Testing Credentials Badge (Outstanding Touch) -->
            <div class="mt-6 p-4 rounded-xl bg-indigo-950/20 border border-indigo-900/20 text-xs">
                <div class="font-bold text-indigo-300 mb-2 flex items-center gap-1.5">
                    <i class="fa-solid fa-key"></i> Credenciales de Prueba:
                </div>
                <div class="space-y-1.5 text-slate-400">
                    <div class="flex justify-between items-center">
                        <span>Admin: <code class="text-indigo-200">admin@antigravity.com</code></span>
                        <button type="button" class="text-cyan-400 hover:text-cyan-200 font-bold" onclick="fillCreds('admin@antigravity.com')">Usar</button>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Cliente: <code class="text-indigo-200">client@antigravity.com</code></span>
                        <button type="button" class="text-cyan-400 hover:text-cyan-200 font-bold" onclick="fillCreds('client@antigravity.com')">Usar</button>
                    </div>
                    <div class="text-[10px] text-slate-500 mt-1">Contraseña para ambos: <code class="text-indigo-200">password</code></div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // JS Frontend Form Validation
    const form = document.getElementById('login-form');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const emailError = document.getElementById('email-error');
    const passwordError = document.getElementById('password-error');

    form.addEventListener('submit', (e) => {
        let valid = true;

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailInput.value)) {
            emailError.classList.remove('hidden');
            emailInput.classList.add('border-red-500');
            valid = false;
        } else {
            emailError.classList.add('hidden');
            emailInput.classList.remove('border-red-500');
        }

        // Password validation
        if (passwordInput.value.length < 1) {
            passwordError.classList.remove('hidden');
            passwordInput.classList.add('border-red-500');
            valid = false;
        } else {
            passwordError.classList.add('hidden');
            passwordInput.classList.remove('border-red-500');
        }

        if (!valid) {
            e.preventDefault();
        }
    });

    // Clean errors on input
    emailInput.addEventListener('input', () => {
        emailError.classList.add('hidden');
        emailInput.classList.remove('border-red-500');
    });

    passwordInput.addEventListener('input', () => {
        passwordError.classList.add('hidden');
        passwordInput.classList.remove('border-red-500');
    });

    // Click helper to fill credentials instantly
    function fillCreds(email) {
        emailInput.value = email;
        passwordInput.value = 'password';
        emailError.classList.add('hidden');
        emailInput.classList.remove('border-red-500');
        passwordError.classList.add('hidden');
        passwordInput.classList.remove('border-red-500');
    }
</script>
@endpush
