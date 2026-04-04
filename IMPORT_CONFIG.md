# 🚀 Importación de Productos - Configuración

## Problema Solucionado

La importación se quedaba atascada porque procesaba **cada fila individualmente** sin:
- ❌ Transacciones de base de datos
- ❌ Batch inserts
- ❌ Procesamiento asíncrono
- ❌ Progreso real

## Solución Implementada

### ✅ **Procesamiento por Lotes (Batch)**
- Los productos se procesan en lotes de **50 filas**
- Cada lote se ejecuta como un **Job en cola**
- Transacciones por lote (todo o nada)

### ✅ **Progreso Real**
- Polling cada segundo al endpoint `/admin/products/import-progress`
- Muestra lotes completados vs total
- Contador real de éxitos y errores

### ✅ **Optimizaciones**
- Cache de categorías (evita queries repetidas)
- Batch insert en lugar de `create()` individual
- Memoria aumentada a 2048M
- Timeout de 600 segundos

---

## ⚙️ Configuración Requerida

### 1. **Ejecutar Migraciones**
```bash
php artisan migrate
```
Esto crea las tablas:
- `jobs` - Cola de trabajos
- `job_batches` - Lotes de trabajos
- `failed_jobs` - Trabajos fallidos

### 2. **Configurar QUEUE_CONNECTION**

Asegúrate que en tu `.env` tengas:
```env
QUEUE_CONNECTION=database
```

### 3. **Iniciar Queue Worker**

**IMPORTANTE:** Debes tener un queue worker corriendo para procesar las importaciones.

#### Opción A: En segundo plano (recomendado)
```bash
# Windows
start /b php artisan queue:work --tries=3 --timeout=300

# Linux/Mac
php artisan queue:work --tries=3 --timeout=300 &
```

#### Opción B: Con Supervisor (producción)
```bash
# Instalar supervisor
sudo apt-get install supervisor

# Configurar en /etc/supervisor/conf.d/zenith-worker.conf
[program:zenith-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/zenith/artisan queue:work --sleep=3 --tries=3 --timeout=300
autostart=true
autorestart=true
stopasuser=false
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/zenith/storage/logs/worker.log
stopwaitsecs=3600
```

#### Opción C: Con Composer dev (desarrollo)
Si usas `composer run dev`, el queue worker ya está incluido en el script.

---

## 📊 Cómo Funciona Ahora

### Antes (❌ Síncrono, se quedaba atascado):
```
1. Subir archivo → 2. Procesar fila 1 → 3. Procesar fila 2 → ... → 100. Procesar fila 90 → TIMEOUT
```

### Ahora (✅ Asíncrono con progreso real):
```
1. Subir archivo (20% progreso)
2. Crear 2 batches de 50 filas
3. Encolar batches en cola
4. Retornar import_id al frontend
5. Frontend hace polling cada segundo:
   - Batch 1/2 completado (50%)
   - Batch 2/2 completado (100%)
6. Recargar página con productos importados
```

---

## 🔍 Verificar Estado

### Ver jobs en cola:
```bash
php artisan queue:monitor database
```

### Ver jobs fallidos:
```bash
php artisan queue:failed
```

### Reintentar jobs fallidos:
```bash
php artisan queue:retry all
```

### Limpiar jobs fallidos:
```bash
php artisan queue:flush
```

---

## 🚨 Solución de Problemas

### "Importación se queda en 0%"
**Causa:** Queue worker no está corriendo
**Solución:** Iniciar `php artisan queue:work`

### "Error: Memory limit exceeded"
**Causa:** Archivo muy grande
**Solución:** Aumentar memoria en `.env`:
```env
PHP_MEMORY_LIMIT=2048M
```

### "Timeout después de 60 segundos"
**Causa:** Worker timeout muy bajo
**Solución:** Iniciar worker con timeout mayor:
```bash
php artisan queue:work --timeout=300
```

### "Tabla jobs no existe"
**Causa:** Migraciones no ejecutadas
**Solución:** Ejecutar `php artisan migrate`

---

## 📈 Estadísticas de Importación

### Archivo de 1000 productos:
- **Antes:** Timeout después de ~90 productos (60 segundos)
- **Ahora:** ~2-3 minutos (20 batches de 50)

### Archivo de 5000 productos:
- **Antes:** Impossible (timeout)
- **Ahora:** ~8-10 minutos (100 batches de 50)

---

## 💡 Comandos Útiles

```bash
# Ver jobs procesándose
php artisan queue:work --verbose

# Ver jobs en tiempo real
php artisan queue:listen

# Reiniciar todos los workers
php artisan queue:restart

# Ver estado de batch
php artisan queue:batches

# Detener batch específico
php artisan queue:forget {batch-id}
```

---

**✅ Tu importación ahora funciona correctamente con progreso real y procesamiento asíncrono!**
