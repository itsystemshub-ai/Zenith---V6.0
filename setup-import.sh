#!/bin/bash

echo "🚀 Configurando sistema de importación de productos..."
echo "======================================================"

# Verificar .env
if [ ! -f ".env" ]; then
    echo "❌ Error: .env no existe. Ejecuta: cp .env.example .env"
    exit 1
fi

# Verificar QUEUE_CONNECTION
QUEUE_CONN=$(grep "QUEUE_CONNECTION" .env | cut -d'=' -f2)
if [ "$QUEUE_CONN" != "database" ]; then
    echo "⚙️  Configurando QUEUE_CONNECTION=database..."
    if grep -q "QUEUE_CONNECTION" .env; then
        sed -i "s/QUEUE_CONNECTION=.*/QUEUE_CONNECTION=database/" .env
    else
        echo "QUEUE_CONNECTION=database" >> .env
    fi
    echo "✅ QUEUE_CONNECTION configurado"
else
    echo "✅ QUEUE_CONNECTION ya está configurado"
fi

# Ejecutar migraciones
echo ""
echo "📊 Ejecutando migraciones de jobs..."
php artisan migrate --path=database/migrations/0001_01_01_000004_create_jobs_table.php --force

if [ $? -eq 0 ]; then
    echo "✅ Tablas de jobs creadas"
else
    echo "❌ Error al ejecutar migraciones"
    exit 1
fi

# Limpiar cache
echo ""
echo "🧹 Limpiando cache..."
php artisan config:clear
php artisan cache:clear

echo ""
echo "======================================================"
echo "✨ Configuración completada!"
echo "======================================================"
echo ""
echo "📝 Para iniciar importaciones, ejecuta:"
echo "   composer run dev"
echo ""
echo "Esto iniciará automáticamente:"
echo "  - Servidor Laravel"
echo "  - Queue Worker (para procesar imports)"
echo "  - Vite (frontend)"
echo "  - Logs en tiempo real"
echo ""
echo "📚 Ver IMPORT_CONFIG.md para más información"
echo ""
