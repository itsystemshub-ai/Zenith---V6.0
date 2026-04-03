#!/bin/bash

# Script de instalación del Monorepo - Radiadores y Tanques de Venezuela

echo "🚀 Instalando Sistema de Gestión - Radiadores y Tanques"
echo "========================================================"

# Verificar que estamos en el directorio correcto
if [ ! -f "composer.json" ]; then
    echo "❌ Error: composer.json no encontrado. Ejecuta este script desde saveweb2zip-com-rytdv-com-ve/"
    exit 1
fi

echo "✅ Directorio correcto"

# Paso 1: Instalar dependencias de PHP
echo ""
echo "📦 Instalando dependencias de Composer..."
composer install --no-interaction --prefer-dist --optimize-autoloader

if [ $? -ne 0 ]; then
    echo "❌ Error instalando dependencias de Composer"
    exit 1
fi

echo "✅ Dependencias de PHP instaladas"

# Paso 2: Configurar .env
echo ""
echo "⚙️  Configurando archivo .env..."
if [ ! -f ".env" ]; then
    cp .env.example .env
    echo "✅ .env creado desde .env.example"
else
    echo "✅ .env ya existe"
fi

# Paso 3: Generar APP_KEY
echo ""
echo "🔑 Generando APP_KEY..."
php artisan key:generate
echo "✅ APP_KEY generado"

# Paso 4: Configurar base de datos
echo ""
echo "🗄️  Configurando base de datos..."
if [ ! -f "database/database.sqlite" ]; then
    touch database/database.sqlite
    echo "✅ Base de datos SQLite creada"
else
    echo "✅ Base de datos SQLite ya existe"
fi

# Paso 5: Ejecutar migraciones
echo ""
echo "📊 Ejecutando migraciones..."
php artisan migrate:fresh --seed --no-interaction

if [ $? -ne 0 ]; then
    echo "❌ Error ejecutando migraciones"
    exit 1
fi

echo "✅ Migraciones ejecutadas"

# Paso 6: Instalar dependencias de Node
echo ""
echo "📦 Instalando dependencias de Node.js..."
npm install --no-progress

if [ $? -ne 0 ]; then
    echo "❌ Error instalando dependencias de Node"
    exit 1
fi

echo "✅ Dependencias de Node instaladas"

# Paso 7: Compilar assets
echo ""
echo "🔨 Compilando assets..."
npm run build

if [ $? -ne 0 ]; then
    echo "❌ Error compilando assets"
    exit 1
fi

echo "✅ Assets compilados"

# Paso 8: Limpiar caché
echo ""
echo "🧹 Limpiando caché..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo "✅ Caché limpiada"

# Resumen
echo ""
echo "========================================================"
echo "✨ ¡Instalación completada exitosamente!"
echo "========================================================"
echo ""
echo "📝 Usuarios de prueba:"
echo "   Admin:   admin@rytdv.com / admin123"
echo "   Manager: manager@rytdv.com / manager123"
echo "   Cliente: cliente@ejemplo.com / cliente123"
echo ""
echo "🚀 Para iniciar el servidor de desarrollo:"
echo "   composer run dev"
echo ""
echo "📚 Ver documentación en:"
echo "   - README.md (raíz del monorepo)"
echo "   - MONOREPO.md (estructura del monorepo)"
echo "   - GUIA_INICIO.md (guía de inicio rápido)"
echo ""
