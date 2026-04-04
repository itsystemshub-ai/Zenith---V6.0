@extends('layouts.public')

@section('title', 'Ingreso al Sistema')

@section('content')
<div class="zn-container" style="display:flex; justify-content:center; align-items:center; min-height:80vh;">
    <div class="zn-glass zn-fade-up" style="max-width:480px; width:100%; padding:48px; border:1px solid rgba(164,214,94,0.3); box-shadow:0 40px 100px rgba(0,0,0,0.1);">
        <!-- Header -->
        <div style="text-align:center; margin-bottom:40px;">
            <div class="zn-icon-circle zn-icon-circle-green" style="width:72px; height:72px; margin:0 auto 24px; background:rgba(164,214,94,0.1);">
                <span class="material-symbols-outlined" style="font-size:32px; color:#77a33d;">lock_person</span>
            </div>
            <h1 class="zn-heading-lg" style="margin-bottom:8px;">Zenith <span class="zn-text-green">Premium</span></h1>
            <p class="zn-text-muted" style="font-size:14px; font-weight:500;">Ingresa tus credenciales autorizadas</p>
        </div>

        @if ($errors->any())
            <div style="background:rgba(220,38,38,0.05); border:1px solid rgba(220,38,38,0.2); padding:16px; border-radius:12px; margin-bottom:32px; color:#dc2626; font-size:14px;">
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:4px;">
                    @foreach ($errors->all() as $error)
                        <li style="display:flex; align-items:center; gap:8px;">
                            <span class="material-symbols-outlined" style="font-size:16px;">error</span>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" style="display:flex; flex-direction:column; gap:24px;">
            @csrf
            
            <div>
                <label style="display:block; font-weight:700; font-size:12px; color:#525252; margin-bottom:10px; text-transform:uppercase; letter-spacing:1px;">Correo Electrónico</label>
                <div style="position:relative;">
                    <span class="material-symbols-outlined" style="position:absolute; left:16px; top:50%; transform:translateY(-50%); font-size:20px; color:#a4d65e;">mail</span>
                    <input type="email" name="email" required autofocus value="{{ old('email') }}" 
                        placeholder="ejemplo@correo.com"
                        style="width:100%; padding:14px 14px 14px 48px; background:rgba(255,255,255,0.7); border:2px solid rgba(0,0,0,0.05); border-radius:12px; font-family:inherit; outline:none; transition:all 0.3s;"
                        onfocus="this.style.borderColor='#a4d65e'; this.style.background='#fff'" onblur="this.style.borderColor='rgba(0,0,0,0.05)'; this.style.background='rgba(255,255,255,0.7)'">
                </div>
            </div>

            <div>
                <label style="display:block; font-weight:700; font-size:12px; color:#525252; margin-bottom:10px; text-transform:uppercase; letter-spacing:1px;">Contraseña</label>
                <div style="position:relative;">
                    <span class="material-symbols-outlined" style="position:absolute; left:16px; top:50%; transform:translateY(-50%); font-size:20px; color:#a4d65e;">lock</span>
                    <input type="password" name="password" required 
                        placeholder="••••••••"
                        style="width:100%; padding:14px 14px 14px 48px; background:rgba(255,255,255,0.7); border:2px solid rgba(0,0,0,0.05); border-radius:12px; font-family:inherit; outline:none; transition:all 0.3s;"
                        onfocus="this.style.borderColor='#a4d65e'; this.style.background='#fff'" onblur="this.style.borderColor='rgba(0,0,0,0.05)'; this.style.background='rgba(255,255,255,0.7)'">
                </div>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; font-size:14px;">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer; color:#666;">
                    <input type="checkbox" name="remember" style="width:16px; height:16px; accent-color:#77a33d; cursor:pointer;"> Recordarme
                </label>
                <a href="#" style="color:#77a33d; font-weight:700; text-decoration:none;">¿Olvidaste tu clave?</a>
            </div>

            <button type="submit" class="zn-btn-primary" style="justify-content:center; padding:18px; font-size:16px; gap:12px; margin-top:8px;">
                <span class="material-symbols-outlined">login</span>
                Iniciar Sesión
            </button>
            
            <div style="text-align:center; margin-top:16px; font-size:14px; color:#888;">
                Si tienes problemas para acceder, <a href="{{ route('contact') }}" style="color:#77a33d; font-weight:700; text-decoration:none;">contáctanos</a>
            </div>
        </form>
    </div>
</div>
@endsection
