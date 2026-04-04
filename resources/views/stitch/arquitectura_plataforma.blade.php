@extends('layouts.public')

@section('title', 'Arquitectura de Plataforma - Mayor de Repuestos La Cima')

@section('content')
<div class="container mx-auto px-6 py-12">
    <article class="prose prose-lg max-w-none">
        <h1 class="text-3xl font-bold text-primary mb-6">Arquitectura de Plataforma Ecommerce Aftermarket Automotriz</h1>
        
        <section class="mb-8">
            <h2 class="text-2xl font-semibold text-primary mb-4">1. Visión General</h2>
            <p class="mb-4">Plataforma especializada en la venta de repuestos para autos, camiones, buses y maquinaria agrícola. El núcleo del sistema es el motor de búsqueda por compatibilidad y la gestión de datos maestros de piezas.</p>
        </section>
        
        <section class="mb-8">
            <h2 class="text-2xl font-semibold text-primary mb-4">2. Stack Tecnológico Sugerido</h2>
            <ul class="list-disc list-inside space-y-2">
                <li><strong>Frontend:</strong> Next.js (App Router) - Crítico para SEO de miles de páginas de productos (SSG/ISR).</li>
                <li><strong>Backend:</strong> Node.js con NestJS - Para una arquitectura modular y escalable.</li>
                <li><strong>Base de Datos Principal:</strong> PostgreSQL - Manejo de relaciones complejas y transacciones.</li>
                <li><strong>Motor de Búsqueda:</strong> ElasticSearch / Algolia - Búsqueda ultra rápida por SKU, OEM y compatibilidad.</li>
                <li><strong>Caché/Sesiones:</strong> Redis - Para carritos persistentes y caché de consultas de compatibilidad.</li>
                <li><strong>Almacenamiento de Imágenes:</strong> Cloudinary o AWS S3 + CloudFront - Optimización automática y entrega vía CDN.</li>
            </ul>
        </section>
        
        <section class="mb-8">
            <h2 class="text-2xl font-semibold text-primary mb-4">3. Modelo de Datos (ERD Simplificado)</h2>
            <pre class="bg-gray-50 p-4 rounded overflow-x-auto"><code class="language-sql">-- Tabla de Productos (Repuestos)
CREATE TABLE products (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    sku VARCHAR(50) UNIQUE NOT NULL,
    oem_number VARCHAR(50),
    brand_id UUID REFERENCES brands(id),
    category_id UUID REFERENCES categories(id),
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(12,2),
    weight DECIMAL(8,2),
    created_at TIMESTAMP DEFAULT NOW()
);

-- Tabla de Vehículos (Árbol de Aplicación)
CREATE TABLE vehicles (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    type ENUM('car', 'truck', 'bus', 'tractor'),
    make VARCHAR(100),
    model VARCHAR(100),
    year_start INTEGER,
    year_end INTEGER,
    engine_code VARCHAR(100)
);

-- Tabla de Compatibilidad (Relación Muchos a Muchos)
-- Una pieza sirve para muchos vehículos y viceversa.
CREATE TABLE product_compatibilities (
    product_id UUID REFERENCES products(id),
    vehicle_id UUID REFERENCES vehicles(id),
    notes TEXT, -- Observaciones específicas (ej. "Solo eje delantero")
    PRIMARY KEY (product_id, vehicle_id)
);

-- Gestión Multi-Almacén
CREATE TABLE warehouses (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    name VARCHAR(100),
    location_code VARCHAR(20)
);

CREATE TABLE inventory (
    product_id UUID REFERENCES products(id),
    warehouse_id UUID REFERENCES warehouses(id),
    stock_quantity INTEGER DEFAULT 0,
    PRIMARY KEY (product_id, warehouse_id)
);</code></pre>
        </section>
        
        <section class="mb-8">
            <h2 class="text-2xl font-semibold text-primary mb-4">4. Estrategia de Integración</h2>
            <ul class="list-disc list-inside space-y-2">
                <li><strong>Catálogos Externos (TecDoc):</strong> Sincronización vía API/FTP para actualizar referencias cruzadas y fotos técnicas.</li>
                <li><strong>Pagos B2B/B2C:</strong> Stripe o Adyen para pagos con tarjeta y transferencias bancarias (necesario para flotas/talleres).</li>
            </ul>
        </section>
        
        <section class="mb-8">
            <h2 class="text-2xl font-semibold text-primary mb-4">5. Estrategia de Imágenes</h2>
            <ul class="list-disc list-inside space-y-2">
                <li>Uso de <strong>WebP/AVIF</strong> para reducción de peso.</li>
                <li><strong>Lazy Loading</strong> agresivo.</li>
                <li>Transformaciones dinámicas en el edge (CDN) para ajustar el tamaño según el dispositivo del usuario.</li>
            </ul>
        </section>
    </article>
</div>
@endsection

@push('styles')
<style>
    /* Estilos específicos para esta página de documentación */
    .prose { color: #1a1a1a; }
    .prose h2 { color: #ceff5e; margin-top: 1.5em; }
    .prose strong { color: #1a1a1a; }
    .prose ul { margin-left: 1.5em; }
</style>
@endpush
