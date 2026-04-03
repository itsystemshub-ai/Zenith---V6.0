@extends('layouts.app')

@section('content')
<div class="container" style="padding: 80px 15px; background-color: #f8f9fa;">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5 mx-auto" style="max-width: 500px; margin: 0 auto;">
            <div class="login-wrapper" style="background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid #eef0f2;">
                
                <div class="text-center mb-4" style="text-align: center; margin-bottom: 30px;">
                    <div style="width: 60px; height: 60px; background: rgba(29, 158, 74, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <span class="fa fa-user" style="font-size: 24px; color: #1d9e4a;"></span>
                    </div>
                    <h2 style="font-weight: 700; color: #333; margin-bottom: 10px; font-size: 24px;">¡Bienvenido de nuevo!</h2>
                    <p style="color: #777; font-size: 14px;">Ingresa tus credenciales para acceder</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger" style="background: #fff5f5; border: 1px solid #fed7d7; color: #c53030; padding: 12px; border-radius: 8px; margin-bottom: 25px; font-size: 14px;">
                        <div style="display: flex; align-items: center;">
                            <span class="fa fa-exclamation-circle" style="margin-right: 10px;"></span>
                            <ul style="margin: 0; padding-left: 15px; list-style: none;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    
                    <div class="form-group" style="margin-bottom: 25px;">
                        <label for="email" style="display: block; margin-bottom: 8px; font-weight: 600; color: #444; font-size: 14px;">Correo Electrónico</label>
                        <div style="position: relative;">
                            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 45px; display: flex; align-items: center; justify-content: center; color: #999;">
                                <span class="fa fa-envelope"></span>
                            </div>
                            <input type="email" name="email" id="email" class="form-control" required autofocus value="{{ old('email') }}" 
                                placeholder="ejemplo@correo.com"
                                style="width: 100%; padding: 12px 15px 12px 45px; border: 2px solid #eef0f2; border-radius: 8px; background: #fff; transition: all 0.3s; color: #333; font-size: 15px;">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 25px;">
                        <label for="password" style="display: block; margin-bottom: 8px; font-weight: 600; color: #444; font-size: 14px;">Contraseña</label>
                        <div style="position: relative;">
                            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 45px; display: flex; align-items: center; justify-content: center; color: #999;">
                                <span class="fa fa-lock"></span>
                            </div>
                            <input type="password" name="password" id="password" class="form-control" required 
                                placeholder="••••••••"
                                style="width: 100%; padding: 12px 15px 12px 45px; border: 2px solid #eef0f2; border-radius: 8px; background: #fff; transition: all 0.3s; color: #333; font-size: 15px;">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4" style="display: flex; justify-content: space-between; margin-bottom: 30px; font-size: 14px;">
                        <label style="display: flex; align-items: center; cursor: pointer; color: #666; margin: 0;">
                            <input type="checkbox" name="remember" style="margin-right: 8px; width: auto;"> <span style="position: relative; top: 1px;">Recordarme</span>
                        </label>
                        <a href="#" style="color: #1d9e4a; text-decoration: none; font-weight: 500;">¿Olvidaste tu clave?</a>
                    </div>

                    <button type="submit" style="width: 100%; padding: 14px; border: none; border-radius: 8px; background: #1d9e4a; color: #fff; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(29, 158, 74, 0.2);">
                        INGRESAR
                    </button>
                    
                    <div style="margin-top: 25px; text-align: center; font-size: 14px; color: #777;">
                        ¿No tienes una cuenta? <a href="{{ route('contact') }}" style="color: #1d9e4a; font-weight: 600; text-decoration: none;">Contáctanos</a>
                    </div>
                </form>
            </div>
            
            <div style="text-align: center; margin-top: 30px; color: #999; font-size: 13px;">
                &copy; {{ date('Y') }} Radiadores y Tanques de Venezuela. Todos los derechos reservados.
            </div>
        </div>
    </div>
</div>

<style>
    .login-wrapper input:focus {
        border-color: #1d9e4a !important;
        outline: none;
        box-shadow: 0 0 0 4px rgba(29, 158, 74, 0.1);
    }
    .login-wrapper button:hover {
        background: #157a38 !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(29, 158, 74, 0.3) !important;
    }
    .login-wrapper button:active {
        transform: translateY(0);
    }
    .login-wrapper a:hover {
        text-decoration: underline !important;
    }
</style>
@endsection
