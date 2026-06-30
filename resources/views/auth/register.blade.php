@extends('layouts.app')

@section('title', 'Registro de Cuenta')

@section('content')
<div class="container mx-auto px-4 py-16 flex-grow flex items-center justify-center relative z-10">
    <div class="w-full max-w-md">
        
        <!-- Glassmorphism Card -->
        <div class="glass-panel rounded-3xl p-8 md:p-10 shadow-2xl relative overflow-hidden neon-border-glow">
            
            <!-- Glow background overlay inside the card -->
            <div class="absolute -top-10 -left-10 w-32 h-32 rounded-full bg-cyan-500/10 blur-2xl"></div>
            
            <div class="text-center mb-8 relative">
                <h1 class="text-3xl font-black tracking-tight text-white mb-2">
                    CREAR CUENTA
                </h1>
                <p class="text-xs text-slate-400">Únete a la tienda deportiva líder en rendimiento</p>
            </div>

            <form id="register-form" action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Name Input -->
                <div class="space-y-1.5">
                    <label for="name" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Nombre Completo</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" name="name" id="name" 
                            class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all" 
                            placeholder="Juan Pérez" value="{{ old('name') }}" required>
                    </div>
                    <span id="name-error" class="text-xs text-red-400 hidden flex items-center gap-1 mt-1">
                        <i class="fa-solid fa-circle-info"></i> El nombre es obligatorio
                    </span>
                </div>

                <!-- Email Input -->
                <div class="space-y-1.5">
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
                        <i class="fa-solid fa-circle-info"></i> Introduce un correo válido
                    </span>
                </div>

                <!-- Role Input (Convenience for testing) -->
                <div class="space-y-1.5">
                    <label for="role" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Tipo de Usuario</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                            <i class="fa-solid fa-user-gear"></i>
                        </span>
                        <select name="role" id="role" 
                            class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all appearance-none cursor-pointer">
                            <option value="client" {{ old('role') === 'client' ? 'selected' : '' }}>Cliente (Comprar artículos)</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrador (Gestionar Tienda)</option>
                        </select>
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </span>
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-1.5">
                    <label for="password" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Contraseña</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="password" 
                            class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all" 
                            placeholder="Mínimo 8 caracteres" required>
                    </div>
                    <span id="password-error" class="text-xs text-red-400 hidden flex items-center gap-1 mt-1">
                        <i class="fa-solid fa-circle-info"></i> La contraseña debe tener al menos 8 caracteres
                    </span>
                </div>

                <!-- Confirm Password Input -->
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Confirmar Contraseña</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                            <i class="fa-solid fa-circle-check"></i>
                        </span>
                        <input type="password" name="password_confirmation" id="password_confirmation" 
                            class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all" 
                            placeholder="Repite la contraseña" required>
                    </div>
                    <span id="confirm-error" class="text-xs text-red-400 hidden flex items-center gap-1 mt-1">
                        <i class="fa-solid fa-circle-info"></i> Las contraseñas no coinciden
                    </span>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                    class="cursor-pointer w-full mt-4 py-3.5 px-4 rounded-xl bg-gradient-to-r from-indigo-500 to-cyan-500 text-white font-bold text-sm tracking-wide shadow-lg hover:shadow-indigo-500/20 transform hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                    <span>CREAR CUENTA</span>
                    <i class="fa-solid fa-user-plus text-xs"></i>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-900 text-center">
                <p class="text-xs text-slate-400">
                    ¿Ya tienes una cuenta? 
                    <a href="{{ route('login') }}" class="text-cyan-400 font-bold hover:underline">Inicia sesión aquí</a>
                </p>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // JS Frontend Form Validation
    const form = document.getElementById('register-form');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');

    const nameError = document.getElementById('name-error');
    const emailError = document.getElementById('email-error');
    const passwordError = document.getElementById('password-error');
    const confirmError = document.getElementById('confirm-error');

    form.addEventListener('submit', (e) => {
        let valid = true;

        // Name validation
        if (nameInput.value.trim().length < 1) {
            nameError.classList.remove('hidden');
            nameInput.classList.add('border-red-500');
            valid = false;
        } else {
            nameError.classList.add('hidden');
            nameInput.classList.remove('border-red-500');
        }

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
        if (passwordInput.value.length < 8) {
            passwordError.classList.remove('hidden');
            passwordInput.classList.add('border-red-500');
            valid = false;
        } else {
            passwordError.classList.add('hidden');
            passwordInput.classList.remove('border-red-500');
        }

        // Confirm validation
        if (passwordInput.value !== confirmInput.value) {
            confirmError.classList.remove('hidden');
            confirmInput.classList.add('border-red-500');
            valid = false;
        } else {
            confirmError.classList.add('hidden');
            confirmInput.classList.remove('border-red-500');
        }

        if (!valid) {
            e.preventDefault();
        }
    });

    // Clean errors on input
    nameInput.addEventListener('input', () => {
        nameError.classList.add('hidden');
        nameInput.classList.remove('border-red-500');
    });

    emailInput.addEventListener('input', () => {
        emailError.classList.add('hidden');
        emailInput.classList.remove('border-red-500');
    });

    passwordInput.addEventListener('input', () => {
        passwordError.classList.add('hidden');
        passwordInput.classList.remove('border-red-500');
    });

    confirmInput.addEventListener('input', () => {
        confirmError.classList.add('hidden');
        confirmInput.classList.remove('border-red-500');
    });
</script>
@endpush
