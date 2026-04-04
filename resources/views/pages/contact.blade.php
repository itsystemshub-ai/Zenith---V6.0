@extends('layouts.public')

@section('title', 'Contacto - LA CIMA')

@section('content')
<div class="zn-container" style="padding-top:20px; padding-bottom:60px;">
    <!-- Header -->
    <div style="text-align:center; margin-bottom:60px;" class="zn-fade-up">
        <span class="zn-badge zn-badge-green" style="margin-bottom:20px;">
            <span class="material-symbols-outlined" style="font-size:16px">support_agent</span>
            Atención al Cliente
        </span>
        <h1 class="zn-heading-xl" style="margin-bottom:12px;">
            Estamos para <span class="zn-text-gradient">Servirte</span>
        </h1>
        <p class="zn-text-muted" style="font-size:1.1rem; max-width:600px; margin:0 auto;">
            ¿Tienes dudas o necesitas un presupuesto especial? ¡Contáctanos hoy mismo!
        </p>
    </div>

    @if(session('success'))
        <div class="zn-glass zn-fade-up" style="padding:24px; border-color:#22c55e; background:rgba(34,197,94,0.05); color:#166534; margin-bottom:48px; display:flex; align-items:center; gap:12px;">
            <span class="material-symbols-outlined" style="font-size:24px;">check_circle</span>
            <span style="font-weight:700;">{{ session('success') }}</span>
        </div>
    @endif

    <div class="zn-grid-2" style="gap:48px; align-items:flex-start;">
        <!-- Información de Contacto -->
        <div class="zn-glass zn-fade-up" style="padding:48px; position:relative; overflow:hidden;">
            <h2 class="zn-heading-lg" style="margin-bottom:32px; display:flex; align-items:center; gap:16px;">
                <span class="material-symbols-outlined zn-text-green" style="font-size:32px;">contact_support</span>
                Canales de Atención
            </h2>
            
            <div style="display:flex; flex-direction:column; gap:32px;">
                <!-- RIF Card -->
                <div class="zn-card" style="padding:24px; background:rgba(240,249,232,0.5); border:1px solid rgba(164,214,94,0.2);">
                    <h3 style="font-weight:800; color:#1a1a1a; font-size:1.1rem; margin-bottom:8px;">MAYOR DE REPUESTO LA CIMA, C.A</h3>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span class="material-symbols-outlined" style="font-size:16px; color:#a4d65e;">info</span>
                        <p style="font-family:'Courier New', monospace; font-weight:700; color:#525252;">RIF: {{ config('app.rif', 'J-40308741-5') }}</p>
                    </div>
                </div>

                <!-- Contact Items -->
                <div style="display:grid; grid-template-columns: 1fr; gap:24px;">
                    @php
                        $contactItems = [
                            ['icon' => 'location_on', 'label' => 'Ubicación', 'value' => config('app.address', 'VALENCIA, EDO. CARABOBO')],
                            ['icon' => 'call', 'label' => 'Teléfonos', 'value' => config('app.phone', '+58424-4582766')],
                            ['icon' => 'mail', 'label' => 'Correo Electrónico', 'value' => config('app.email', 'lacima.repuestos@gmail.com')],
                            ['icon' => 'schedule', 'label' => 'Horario Especial', 'value' => 'Lunes a Viernes: 8:00 AM - 5:00 PM'],
                        ];
                    @endphp
                    @foreach ($contactItems as $item)
                        <div style="display:flex; gap:20px;">
                            <div class="zn-icon-circle zn-icon-circle-green" style="width:52px; height:52px;">
                                <span class="material-symbols-outlined" style="font-size:24px;">{{ $item['icon'] }}</span>
                            </div>
                            <div>
                                <h4 style="font-weight:700; font-size:14px; color:#8a8a8a; text-transform:uppercase; margin-bottom:4px;">{{ $item['label'] }}</h4>
                                <p style="font-weight:700; color:#1a1a1a; font-size:16px; line-height:1.4;">{{ $item['value'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Formulario de contacto -->
        <div class="zn-card zn-fade-up" style="padding:48px; box-shadow:0 30px 60px rgba(164,214,94,0.15);">
            <h2 class="zn-heading-lg" style="margin-bottom:32px;">Envíanos un Mensaje</h2>
            
            <form action="{{ route('contact.submit') }}" method="POST" style="display:flex; flex-direction:column; gap:24px;">
                @csrf
                
                <div>
                    <label style="display:block; font-weight:700; font-size:13px; color:#525252; margin-bottom:10px; text-transform:uppercase;">Nombre Completo *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        style="width:100%; padding:14px; border:2px solid rgba(0,0,0,0.05); border-radius:12px; font-family:inherit; outline:none; transition:border-color 0.3s;"
                        onfocus="this.style.borderColor='#a4d65e'" onblur="this.style.borderColor='rgba(0,0,0,0.05)'">
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px;">
                    <div>
                        <label style="display:block; font-weight:700; font-size:13px; color:#525252; margin-bottom:10px; text-transform:uppercase;">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            style="width:100%; padding:14px; border:2px solid rgba(0,0,0,0.05); border-radius:12px; font-family:inherit; outline:none; transition:border-color 0.3s;"
                            onfocus="this.style.borderColor='#a4d65e'" onblur="this.style.borderColor='rgba(0,0,0,0.05)'">
                    </div>
                    <div>
                        <label style="display:block; font-weight:700; font-size:13px; color:#525252; margin-bottom:10px; text-transform:uppercase;">Teléfono</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            style="width:100%; padding:14px; border:2px solid rgba(0,0,0,0.05); border-radius:12px; font-family:inherit; outline:none; transition:border-color 0.3s;"
                            onfocus="this.style.borderColor='#a4d65e'" onblur="this.style.borderColor='rgba(0,0,0,0.05)'">
                    </div>
                </div>

                <div>
                    <label style="display:block; font-weight:700; font-size:13px; color:#525252; margin-bottom:10px; text-transform:uppercase;">Asunto *</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" required
                        style="width:100%; padding:14px; border:2px solid rgba(0,0,0,0.05); border-radius:12px; font-family:inherit; outline:none; transition:border-color 0.3s;"
                        onfocus="this.style.borderColor='#a4d65e'" onblur="this.style.borderColor='rgba(0,0,0,0.05)'">
                </div>

                <div>
                    <label style="display:block; font-weight:700; font-size:13px; color:#525252; margin-bottom:10px; text-transform:uppercase;">Mensaje *</label>
                    <textarea name="message" rows="5" required
                        style="width:100%; padding:14px; border:2px solid rgba(0,0,0,0.05); border-radius:12px; font-family:inherit; outline:none; transition:border-color 0.3s; resize:none;"
                        onfocus="this.style.borderColor='#a4d65e'" onblur="this.style.borderColor='rgba(0,0,0,0.05)'">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="zn-btn-primary" style="justify-content:center; padding:18px; font-size:16px; margin-top:8px;">
                    <span class="material-symbols-outlined">send</span>
                    Enviar Mensaje ahora
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
