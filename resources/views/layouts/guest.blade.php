<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LA CIMA') }} - Auth</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />

        <!-- Vite Assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Zenith Premium Design System (Inline Fallback) -->
        <style>
            [x-cloak] { display: none !important; }
            body {
                font-family: 'League Spartan', sans-serif;
                background: linear-gradient(135deg, #f8fcf4 0%, #f0f9e8 30%, #f5f7f3 100%);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }

            .zn-card {
                background: #fff;
                border-radius: 20px;
                border: 1px solid rgba(164,214,94,0.2);
                box-shadow: 0 20px 50px rgba(0,0,0,0.06);
                padding: 48px;
                width: 100%;
                max-width: 480px;
                position: relative;
                overflow: hidden;
            }

            .zn-glass {
                background: rgba(255,255,255,0.7);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border-radius: 24px;
                border: 1px solid rgba(164,214,94,0.3);
                box-shadow: 0 40px 100px rgba(0,0,0,0.1);
            }

            .zn-icon-circle {
                width: 72px; height: 72px; border-radius: 50%;
                display: flex; align-items: center; justify-content: center;
                margin: 0 auto 24px; background: rgba(164,214,94,0.1);
            }

            .zn-heading-lg { font-size: 1.75rem; font-weight: 800; color: #1a1a1a; text-align: center; }
            .zn-text-green { color: #77a33d; }
            .zn-text-muted { color: #8a8a8a; text-align: center; font-size: 14px; font-weight: 500; }

            .zn-input-group { margin-bottom: 24px; }
            .zn-label { display: block; font-weight: 700; font-size: 12px; color: #525252; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
            .zn-input-wrapper { position: relative; }
            .zn-input-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #a4d65e; font-size: 20px; }
            .zn-input {
                width: 100%; padding: 14px 14px 14px 48px; background: rgba(255,255,255,0.8);
                border: 2px solid rgba(0,0,0,0.05); border-radius: 12px; font-family: inherit;
                outline: none; transition: all 0.3s;
            }
            .zn-input:focus { border-color: #a4d65e; background: #fff; box-shadow: 0 0 0 4px rgba(164,214,94,0.1); }

            .zn-btn-primary {
                display: inline-flex; align-items: center; justify-content: center; gap: 10px;
                background: linear-gradient(135deg, #a4d65e 0%, #77a33d 100%);
                color: white; padding: 16px; border-radius: 12px;
                font-weight: 700; font-size: 16px; border: none; cursor: pointer;
                transition: all 0.3s; box-shadow: 0 10px 20px rgba(164,214,94,0.3);
                width: 100%; font-family: inherit;
            }
            .zn-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 15px 30px rgba(164,214,94,0.4); }

            @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
            .zn-fade-up { animation: fadeUp 0.6s ease-out both; }
        </style>
    </head>
    <body>
        <div class="zn-fade-up">
            {{ $slot }}
        </div>
    </body>
</html>
