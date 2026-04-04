@extends('layouts.erp')

@section('title', 'Dashboard Principal - Zenith ERP')

@section('erp-content')
    @php
        // KPIs Generales
        try {
            $totalProductos = \App\Models\Product::count();
            $productosActivos = \App\Models\Product::where('active', true)->count();
            $productosSinStock = \App\Models\Product::where('stock', 0)->count();
            $productosStockBajo = \App\Models\Product::whereBetween('stock', [1, 10])->count();
            $totalOrdenes = \App\Models\Order::count();
            $ordenesCompletadas = \App\Models\Order::where('status', 'completed')->count();
            $ordenesPendientes = \App\Models\Order::where('status', 'pending')->count();
            $ventasTotales = \App\Models\Order::where('status', 'completed')->sum('total');
            $ventasMes = \App\Models\Order::where('status', 'completed')->whereMonth('created_at', now()->month)->sum('total');
            $totalUsuarios = \App\Models\User::count();
            
            // Órdenes recientes para tabla premium
            $recentOrders = \App\Models\Order::with('user')->latest()->take(5)->get();
        } catch (\Exception $e) {
            $totalProductos = 0; $totalOrdenes = 0; $ventasTotales = 0; $productosSinStock = 0; $productosStockBajo = 0; $ventasMes = 0; $totalUsuarios = 0; $productosActivos = 0; $ordenesCompletadas = 0; $ordenesPendientes = 0; $recentOrders = collect();
        }
    @endphp

    <div class="zn-fade-up">
        <!-- Dashboard Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; background: white; padding: 24px 32px; border-radius: 20px; border: 1px solid rgba(164,214,94,0.2); box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
            <div>
                <h1 style="font-size: 32px; font-weight: 800; color: #1a1a1a; letter-spacing: -0.5px;">Panel de <span class="zn-text-green">Control</span></h1>
                <p style="color: #666; font-size: 15px; font-weight: 500;">Hola, <strong>{{ auth()->user()->name }}</strong>. Estas son las métricas de hoy.</p>
            </div>
            <div style="display: flex; gap: 12px;">
                <div style="text-align: right; margin-right: 16px;">
                    <div style="font-size: 12px; font-weight: 700; color: #888; text-transform: uppercase;">Hoy</div>
                    <div style="font-size: 16px; font-weight: 800; color: #1a1a1a;">{{ now()->format('d M, Y') }}</div>
                </div>
                <button class="zn-btn-primary" style="padding: 12px 24px; border-radius: 12px;">
                    <span class="material-symbols-outlined">add_shopping_cart</span>
                    Nueva Orden
                </button>
            </div>
        </div>

        <!-- KPI Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; margin-bottom: 40px;">
            <!-- Ventas Mensuales -->
            <div class="zn-card" style="padding: 28px; position: relative;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div class="zn-icon-circle zn-bg-green-soft" style="width: 48px; height: 48px; border-radius: 14px;">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                    <div style="color: #10b981; font-weight: 800; font-size: 13px; display: flex; align-items: center; gap: 4px;">
                        <span class="material-symbols-outlined" style="font-size: 16px;">trending_up</span>
                        +14.2%
                    </div>
                </div>
                <h4 style="color: #888; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">Ventas del Mes</h4>
                <div style="font-size: 34px; font-weight: 800; color: #1a1a1a;">${{ number_format($ventasMes, 2) }}</div>
                <div style="margin-top: 16px; width: 100%; height: 4px; background: #f0f0f0; border-radius: 10px; overflow: hidden;">
                    <div style="width: 70%; height: 100%; background: #a4d65e;"></div>
                </div>
            </div>

            <!-- Inventario Activo -->
            <div class="zn-card" style="padding: 28px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div class="zn-icon-circle" style="background: rgba(59,130,246,0.1); color: #3b82f6; width: 48px; height: 48px; border-radius: 14px;">
                        <span class="material-symbols-outlined">inventory</span>
                    </div>
                    @if($productosStockBajo > 0)
                        <span style="color: #f59e0b; font-weight: 700; font-size: 11px; background: rgba(245,158,11,0.1); padding: 4px 10px; border-radius: 20px;">
                            {{ $productosStockBajo }} stock bajo
                        </span>
                    @endif
                </div>
                <h4 style="color: #888; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">Productos Activos</h4>
                <div style="font-size: 34px; font-weight: 800; color: #1a1a1a;">{{ $productosActivos }}</div>
                <p style="margin-top: 12px; font-size: 12px; color: #666; font-weight: 500;">De un total de {{ $totalProductos }} SKUs</p>
            </div>

            <!-- Órdenes Pendientes -->
            <div class="zn-card" style="padding: 28px; background: linear-gradient(135deg, #1a1a1a 0%, #333 100%); border: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div class="zn-icon-circle" style="background: rgba(255,255,255,0.1); color: #a4d65e; width: 48px; height: 48px; border-radius: 14px;">
                        <span class="material-symbols-outlined">pending_actions</span>
                    </div>
                    <span style="color: #fff; font-size: 11px; font-weight: 700; background: rgba(164,214,94,0.2); padding: 4px 10px; border-radius: 20px;">Prioridad</span>
                </div>
                <h4 style="color: #aaa; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">Tareas Pendientes</h4>
                <div style="font-size: 34px; font-weight: 800; color: #fff;">{{ $ordenesPendientes }}</div>
                <p style="margin-top: 12px; font-size: 12px; color: #888; font-weight: 500;">Órdenes esperando despacho</p>
            </div>

             <!-- Usuarios Red -->
             <div class="zn-card" style="padding: 28px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div class="zn-icon-circle" style="background: rgba(139,92,246,0.1); color: #8b5cf6; width: 48px; height: 48px; border-radius: 14px;">
                        <span class="material-symbols-outlined">hub</span>
                    </div>
                </div>
                <h4 style="color: #888; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">Red de Usuarios</h4>
                <div style="font-size: 34px; font-weight: 800; color: #1a1a1a;">{{ $totalUsuarios }}</div>
                <p style="margin-top: 12px; font-size: 12px; color: #666; font-weight: 500;">Clientes y Aliados registrados</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">
            <!-- Órdenes Recientes - Tabla Premium -->
            <div class="zn-card" style="padding: 32px; min-height: 400px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px;">
                    <h3 style="font-size: 20px; font-weight: 800; color: #1a1a1a; display: flex; align-items: center; gap: 12px;">
                        <span class="material-symbols-outlined zn-text-green">list_alt</span>
                        Últimas Órdenes
                    </h3>
                    <a href="{{ route('orders.index') }}" class="zn-text-green" style="font-size: 13px; font-weight: 700; text-decoration: none;">Ver todo</a>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: separate; border-spacing: 0 12px;">
                        <thead>
                            <tr style="text-align: left; color: #888; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                                <th style="padding: 0 16px;">Cliente</th>
                                <th style="padding: 0 16px;">Fecha</th>
                                <th style="padding: 0 16px;">Total</th>
                                <th style="padding: 0 16px;">Estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr style="background: rgba(164,214,94,0.03); transition: all 0.2s;" class="hover:bg-qsp-green-50">
                                    <td style="padding: 16px; border-radius: 12px 0 0 12px;">
                                        <div style="font-weight: 700; color: #1a1a1a;">{{ $order->user->name }}</div>
                                        <div style="font-size: 11px; color: #888;">ID: #{{ $order->id }}</div>
                                    </td>
                                    <td style="padding: 16px; color: #666; font-size: 14px;">{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td style="padding: 16px; font-weight: 800; color: #1a1a1a;">${{ number_format($order->total, 2) }}</td>
                                    <td style="padding: 16px;">
                                        <span style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; 
                                            background: {{ $order->status === 'completed' ? 'rgba(16,185,129,0.1)' : 'rgba(245,158,11,0.1)' }}; 
                                            color: {{ $order->status === 'completed' ? '#10b981' : '#f59e0b' }};">
                                            {{ $order->status === 'completed' ? 'Completado' : 'Pendiente' }}
                                        </span>
                                    </td>
                                    <td style="padding: 16px; text-align: right; border-radius: 0 12px 12px 0;">
                                        <span class="material-symbols-outlined" style="color: #ccc; cursor: pointer;">chevron_right</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 60px; color: #888;">No hay órdenes recientes</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Módulos Sidebar -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <div class="zn-card zn-glass" style="padding: 28px; background: rgba(255,255,255,0.6);">
                    <h3 style="font-size: 18px; font-weight: 800; color: #1a1a1a; margin-bottom: 20px;">Módulos ERP</h3>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <a href="{{ route('modulos.inventario') }}" style="text-decoration: none;" class="zn-card">
                            <div style="padding: 16px; display: flex; align-items: center; gap: 16px;">
                                <div class="zn-icon-circle zn-bg-green-soft" style="width: 40px; height: 40px; margin: 0; min-width: 40px;">
                                    <span class="material-symbols-outlined" style="font-size: 20px;">inventory_2</span>
                                </div>
                                <span style="font-weight: 700; color: #1a1a1a; font-size: 14px;">Inventario</span>
                            </div>
                        </a>
                        <a href="{{ route('modulos.comercial.ventas') }}" style="text-decoration: none;" class="zn-card">
                            <div style="padding: 16px; display: flex; align-items: center; gap: 16px;">
                                <div class="zn-icon-circle" style="background: rgba(59,130,246,0.1); color: #3b82f6; width: 40px; height: 40px; margin: 0; min-width: 40px;">
                                    <span class="material-symbols-outlined" style="font-size: 20px;">receipt_long</span>
                                </div>
                                <span style="font-weight: 700; color: #1a1a1a; font-size: 14px;">Ventas</span>
                            </div>
                        </a>
                        <a href="{{ route('modulos.bi-avanzado') }}" style="text-decoration: none;" class="zn-card">
                            <div style="padding: 16px; display: flex; align-items: center; gap: 16px;">
                                <div class="zn-icon-circle" style="background: rgba(139,92,246,0.1); color: #8b5cf6; width: 40px; height: 40px; margin: 0; min-width: 40px;">
                                    <span class="material-symbols-outlined" style="font-size: 20px;">monitoring</span>
                                </div>
                                <span style="font-weight: 700; color: #1a1a1a; font-size: 14px;">BI Avanzado</span>
                            </div>
                        </a>
                        <a href="{{ route('modulos.configuracion') }}" style="text-decoration: none;" class="zn-card">
                            <div style="padding: 16px; display: flex; align-items: center; gap: 16px;">
                                <div class="zn-icon-circle" style="background: rgba(107,114,128,0.1); color: #6b7280; width: 40px; height: 40px; margin: 0; min-width: 40px;">
                                    <span class="material-symbols-outlined" style="font-size: 20px;">tune</span>
                                </div>
                                <span style="font-weight: 700; color: #1a1a1a; font-size: 14px;">Ajustes</span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Soporte Técnico Card -->
                <div class="zn-card" style="padding: 24px; background: linear-gradient(135deg, #a4d65e 0%, #77a33d 100%); border: none;">
                    <div style="color: rgba(255,255,255,0.8); font-size: 12px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Asistencia QSP</div>
                    <h4 style="color: white; font-size: 18px; font-weight: 800; margin-bottom: 12px;">¿Necesitas soporte técnico?</h4>
                    <p style="color: rgba(255,255,255,0.9); font-size: 13px; line-height: 1.5; margin-bottom: 20px;">Contacta con nuestro equipo de infraestructura para resolver dudas del sistema.</p>
                    <button style="width: 100%; padding: 12px; background: white; color: #77a33d; border: none; border-radius: 10px; font-weight: 800; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">support_agent</span>
                        Contactar Soporte
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
