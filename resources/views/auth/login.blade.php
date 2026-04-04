<x-guest-layout>
    <div class="zn-card zn-glass">
        <!-- Header -->
        <div style="margin-bottom: 40px; text-align: center;">
            <div class="zn-icon-circle">
                <span class="material-symbols-outlined" style="font-size: 32px; color: #77a33d;">lock_person</span>
            </div>
            <h1 class="zn-heading-lg">Zenith <span class="zn-text-green">Premium</span></h1>
            <p class="zn-text-muted">Ingresa tus credenciales autorizadas</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="zn-input-group">
                <label for="email" class="zn-label">Correo Electrónico</label>
                <div class="zn-input-wrapper">
                    <span class="material-symbols-outlined zn-input-icon">mail</span>
                    <input id="email" class="zn-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@zenith.com">
                </div>
                <x-input-error :messages="$errors->get('email')" style="color: #dc2626; font-size: 12px; margin-top: 4px;" />
            </div>

            <!-- Password -->
            <div class="zn-input-group">
                <label for="password" class="zn-label">Contraseña</label>
                <div class="zn-input-wrapper">
                    <span class="material-symbols-outlined zn-input-icon">lock</span>
                    <input id="password" class="zn-input" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                </div>
                <x-input-error :messages="$errors->get('password')" style="color: #dc2626; font-size: 12px; margin-top: 4px;" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; font-size: 14px;">
                <label for="remember_me" style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #666;">
                    <input id="remember_me" type="checkbox" name="remember" style="width: 16px; height: 16px; accent-color: #77a33d; cursor: pointer;">
                    <span>Recordarme</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="color: #77a33d; font-weight: 700; text-decoration: none;">¿Olvidaste tu clave?</a>
                @endif
            </div>

            <button type="submit" class="zn-btn-primary">
                <span class="material-symbols-outlined">login</span>
                Iniciar Sesión
            </button>

            <div style="text-align: center; margin-top: 24px; font-size: 14px; color: #888;">
                ¿No tienes una cuenta? <a href="{{ route('register') }}" style="color: #77a33d; font-weight: 700; text-decoration: none;">Regístrate</a>
            </div>
        </form>
    </div>
</x-guest-layout>
