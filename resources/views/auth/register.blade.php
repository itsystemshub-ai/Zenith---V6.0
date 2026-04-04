<x-guest-layout>
    <div class="zn-card zn-glass" style="max-width: 520px; padding: 40px;">
        <!-- Header -->
        <div style="margin-bottom: 32px; text-align: center;">
            <div class="zn-icon-circle">
                <span class="material-symbols-outlined" style="font-size: 32px; color: #77a33d;">person_add</span>
            </div>
            <h1 class="zn-heading-lg">Crear <span class="zn-text-green">Cuenta</span></h1>
            <p class="zn-text-muted">Únete a la red regional de repuestos</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="zn-input-group">
                <label for="name" class="zn-label">Nombre Completo</label>
                <div class="zn-input-wrapper">
                    <span class="material-symbols-outlined zn-input-icon">badge</span>
                    <input id="name" class="zn-input" type="text" name="name" :value="old('name')" required autofocus placeholder="Juan Pérez">
                </div>
                <x-input-error :messages="$errors->get('name')" style="color: #dc2626; font-size: 12px; margin-top: 4px;" />
            </div>

            <!-- Email Address -->
            <div class="zn-input-group">
                <label for="email" class="zn-label">Correo Electrónico</label>
                <div class="zn-input-wrapper">
                    <span class="material-symbols-outlined zn-input-icon">mail</span>
                    <input id="email" class="zn-input" type="email" name="email" :value="old('email')" required placeholder="juan@correo.com">
                </div>
                <x-input-error :messages="$errors->get('email')" style="color: #dc2626; font-size: 12px; margin-top: 4px;" />
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Password -->
                <div class="zn-input-group">
                    <label for="password" class="zn-label">Contraseña</label>
                    <div class="zn-input-wrapper">
                        <span class="material-symbols-outlined zn-input-icon">lock</span>
                        <input id="password" class="zn-input" type="password" name="password" required placeholder="••••••••" style="padding-left: 48px;">
                    </div>
                    <x-input-error :messages="$errors->get('password')" style="color: #dc2626; font-size: 12px; margin-top: 4px;" />
                </div>

                <!-- Confirm Password -->
                <div class="zn-input-group">
                    <label for="password_confirmation" class="zn-label">Confirmar Clave</label>
                    <div class="zn-input-wrapper">
                        <span class="material-symbols-outlined zn-input-icon">lock_reset</span>
                        <input id="password_confirmation" class="zn-input" type="password" name="password_confirmation" required placeholder="••••••••" style="padding-left: 48px;">
                    </div>
                </div>
            </div>

            <button type="submit" class="zn-btn-primary" style="margin-top: 16px;">
                <span class="material-symbols-outlined">how_to_reg</span>
                Registrarse ahora
            </button>

            <div style="text-align: center; margin-top: 24px; font-size: 14px; color: #888;">
                ¿Ya tienes una cuenta? <a href="{{ route('login') }}" style="color: #77a33d; font-weight: 700; text-decoration: none;">Inicia Sesión</a>
            </div>
        </form>
    </div>
</x-guest-layout>
