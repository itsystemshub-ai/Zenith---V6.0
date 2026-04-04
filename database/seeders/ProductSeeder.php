<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            // RADIADORES
            ['name' => 'Radiador Toyota Corolla 2015-2019 MT', 'category' => 'RADIADORES', 'price' => 185.00, 'stock' => 15, 'description' => 'Radiador de aluminio de alta calidad para Toyota Corolla transmisión manual. Compatible con modelos 2015-2019.'],
            ['name' => 'Radiador Nissan Sentra 2013-2018 AT', 'category' => 'RADIADORES', 'price' => 195.00, 'stock' => 12, 'description' => 'Radiador automático para Nissan Sentra. Fabricado con materiales de primera calidad.'],
            ['name' => 'Radiador Chevrolet Aveo 2004-2011', 'category' => 'RADIADORES', 'price' => 145.00, 'stock' => 20, 'description' => 'Radiador para Chevrolet Aveo todos los modelos. Garantía de fábrica.'],
            ['name' => 'Radiador Ford Fiesta 2011-2018', 'category' => 'RADIADORES', 'price' => 175.00, 'stock' => 10, 'description' => 'Radiador de aluminio para Ford Fiesta. Máxima eficiencia de enfriamiento.'],
            ['name' => 'Radiador Mazda 3 2014-2018', 'category' => 'RADIADORES', 'price' => 210.00, 'stock' => 8, 'description' => 'Radiador premium para Mazda 3. Compatible con motores 2.0L y 2.5L.'],
            ['name' => 'Radiador Hyundai Accent 2012-2017', 'category' => 'RADIADORES', 'price' => 165.00, 'stock' => 14, 'description' => 'Radiador de alta eficiencia para Hyundai Accent.'],
            ['name' => 'Radiador Kia Rio 2012-2017', 'category' => 'RADIADORES', 'price' => 160.00, 'stock' => 11, 'description' => 'Radiador para Kia Rio. Calidad OEM garantizada.'],
            ['name' => 'Radiador Volkswagen Gol 2009-2016', 'category' => 'RADIADORES', 'price' => 155.00, 'stock' => 18, 'description' => 'Radiador para VW Gol Power/Comfort. Excelente relación calidad-precio.'],

            // BOMBAS DE AGUA
            ['name' => 'Bomba de Agua Toyota Corolla 1.8L', 'category' => 'BOMBA DE AGUA', 'price' => 45.00, 'stock' => 25, 'description' => 'Bomba de agua original para Toyota Corolla motor 1.8L. Incluye empaque.'],
            ['name' => 'Bomba de Agua Nissan Sentra 2.0L', 'category' => 'BOMBA DE AGUA', 'price' => 52.00, 'stock' => 20, 'description' => 'Bomba de agua para Nissan Sentra. Alta durabilidad.'],
            ['name' => 'Bomba de Agua Chevrolet Aveo 1.6L', 'category' => 'BOMBA DE AGUA', 'price' => 35.00, 'stock' => 30, 'description' => 'Bomba de agua para Chevrolet Aveo. Calidad garantizada.'],
            ['name' => 'Bomba de Agua Ford Fiesta 1.6L', 'category' => 'BOMBA DE AGUA', 'price' => 42.00, 'stock' => 22, 'description' => 'Bomba de agua para Ford Fiesta. Incluye empaque y sellos.'],
            ['name' => 'Bomba de Agua Hyundai Accent 1.6L', 'category' => 'BOMBA DE AGUA', 'price' => 38.00, 'stock' => 28, 'description' => 'Bomba de agua para Hyundai Accent. Máxima eficiencia.'],

            // TERMOSTATOS
            ['name' => 'Termostato Toyota 82°C', 'category' => 'TERMOSTATO', 'price' => 18.00, 'stock' => 40, 'description' => 'Termostato original Toyota 82 grados Celsius. Control preciso de temperatura.'],
            ['name' => 'Termostato Nissan 82°C', 'category' => 'TERMOSTATO', 'price' => 16.00, 'stock' => 35, 'description' => 'Termostato para Nissan. Apertura a 82°C.'],
            ['name' => 'Termostato Chevrolet 88°C', 'category' => 'TERMOSTATO', 'price' => 15.00, 'stock' => 45, 'description' => 'Termostato para Chevrolet. Alta calidad.'],
            ['name' => 'Termostato Ford 82°C', 'category' => 'TERMOSTATO', 'price' => 17.00, 'stock' => 38, 'description' => 'Termostato para Ford. Regulación precisa.'],
            ['name' => 'Termostato Universal 82°C', 'category' => 'TERMOSTATO', 'price' => 12.00, 'stock' => 50, 'description' => 'Termostato universal compatible con múltiples vehículos.'],

            // TAPAS DE RADIADOR
            ['name' => 'Tapa de Radiador Toyota 0.9kg/cm²', 'category' => 'TAPA DE RADIADOR', 'price' => 8.00, 'stock' => 60, 'description' => 'Tapa de radiador original Toyota. Presión 0.9 kg/cm².'],
            ['name' => 'Tapa de Radiador Nissan 1.1kg/cm²', 'category' => 'TAPA DE RADIADOR', 'price' => 9.00, 'stock' => 55, 'description' => 'Tapa de radiador para Nissan. Presión 1.1 kg/cm².'],
            ['name' => 'Tapa de Radiador Universal 0.9kg/cm²', 'category' => 'TAPA DE RADIADOR', 'price' => 5.00, 'stock' => 80, 'description' => 'Tapa de radiador universal. Compatible con la mayoría de vehículos.'],
            ['name' => 'Tapa de Radiador con Reservorio', 'category' => 'TAPA DE RADIADOR', 'price' => 12.00, 'stock' => 45, 'description' => 'Tapa de radiador con conexión para reservorio.'],

            // SENSORES
            ['name' => 'Sensor de Temperatura Toyota', 'category' => 'SENSORES', 'price' => 22.00, 'stock' => 30, 'description' => 'Sensor de temperatura del refrigerante para Toyota. Lectura precisa.'],
            ['name' => 'Sensor de Temperatura Nissan', 'category' => 'SENSORES', 'price' => 20.00, 'stock' => 28, 'description' => 'Sensor de temperatura para Nissan. Compatible con múltiples modelos.'],
            ['name' => 'Sensor de Temperatura Chevrolet', 'category' => 'SENSORES', 'price' => 18.00, 'stock' => 35, 'description' => 'Sensor de temperatura para Chevrolet. Alta precisión.'],
            ['name' => 'Switch de Electroventilador Universal', 'category' => 'SENSORES', 'price' => 15.00, 'stock' => 40, 'description' => 'Switch térmico para electroventilador. Activación automática.'],

            // COLMENAS RADIADOR
            ['name' => 'Colmena Radiador Toyota Corolla', 'category' => 'COLMENAS RADIADOR', 'price' => 95.00, 'stock' => 10, 'description' => 'Colmena de radiador para Toyota Corolla. Núcleo de aluminio.'],
            ['name' => 'Colmena Radiador Nissan Sentra', 'category' => 'COLMENAS RADIADOR', 'price' => 100.00, 'stock' => 8, 'description' => 'Colmena para Nissan Sentra. Máxima transferencia de calor.'],
            ['name' => 'Colmena Radiador Chevrolet Aveo', 'category' => 'COLMENAS RADIADOR', 'price' => 75.00, 'stock' => 15, 'description' => 'Colmena para Chevrolet Aveo. Calidad OEM.'],

            // BOMBAS DE GASOLINA
            ['name' => 'Bomba de Gasolina Toyota Corolla', 'category' => 'BOMBAS GASOLINA', 'price' => 85.00, 'stock' => 12, 'description' => 'Bomba de gasolina eléctrica para Toyota Corolla. Alto flujo.'],
            ['name' => 'Bomba de Gasolina Nissan Sentra', 'category' => 'BOMBAS GASOLINA', 'price' => 90.00, 'stock' => 10, 'description' => 'Bomba de gasolina para Nissan Sentra. Presión constante.'],
            ['name' => 'Bomba de Gasolina Chevrolet Aveo', 'category' => 'BOMBAS GASOLINA', 'price' => 65.00, 'stock' => 18, 'description' => 'Bomba de gasolina para Chevrolet Aveo. Incluye filtro.'],
            ['name' => 'Bomba de Gasolina Ford Fiesta', 'category' => 'BOMBAS GASOLINA', 'price' => 78.00, 'stock' => 14, 'description' => 'Bomba de gasolina para Ford Fiesta. Larga duración.'],

            // FILTROS
            ['name' => 'Filtro de Gasolina Universal', 'category' => 'FILTRO DE GASOLINA', 'price' => 5.00, 'stock' => 100, 'description' => 'Filtro de gasolina universal. Compatible con la mayoría de vehículos.'],
            ['name' => 'Filtro de Gasolina Toyota', 'category' => 'FILTRO DE GASOLINA', 'price' => 8.00, 'stock' => 60, 'description' => 'Filtro de gasolina original Toyota. Filtración eficiente.'],
            ['name' => 'Filtro de Gasolina Nissan', 'category' => 'FILTRO DE GASOLINA', 'price' => 7.00, 'stock' => 55, 'description' => 'Filtro de gasolina para Nissan. Alta capacidad de filtrado.'],

            // EMPACADURAS
            ['name' => 'Empacadura de Culata Toyota Corolla', 'category' => 'EMPACADURA CULATA', 'price' => 35.00, 'stock' => 20, 'description' => 'Empacadura de culata para Toyota Corolla. Material multicapa.'],
            ['name' => 'Empacadura de Culata Nissan Sentra', 'category' => 'EMPACADURA CULATA', 'price' => 38.00, 'stock' => 18, 'description' => 'Empacadura de culata para Nissan Sentra. Resistente a altas temperaturas.'],
            ['name' => 'Empacadura de Culata Chevrolet Aveo', 'category' => 'EMPACADURA CULATA', 'price' => 28.00, 'stock' => 25, 'description' => 'Empacadura de culata para Chevrolet Aveo. Sellado perfecto.'],

            // ESTOPERAS
            ['name' => 'Estopera Cigüeñal Delantera Toyota', 'category' => 'ESTOPERA CIGÜEÑAL', 'price' => 12.00, 'stock' => 40, 'description' => 'Estopera de cigüeñal delantera para Toyota. Sellado hermético.'],
            ['name' => 'Estopera Cigüeñal Trasera Toyota', 'category' => 'ESTOPERA CIGÜEÑAL TRASERA', 'price' => 18.00, 'stock' => 30, 'description' => 'Estopera de cigüeñal trasera para Toyota. Material de alta calidad.'],
            ['name' => 'Estopera Árbol de Levas Toyota', 'category' => 'ESTOPERA ÁRBOL LEVAS', 'price' => 10.00, 'stock' => 45, 'description' => 'Estopera de árbol de levas para Toyota. Previene fugas de aceite.'],

            // RODAMIENTOS
            ['name' => 'Rodamiento de Rueda Delantera Toyota', 'category' => 'RODAMIENTOS', 'price' => 25.00, 'stock' => 30, 'description' => 'Rodamiento de rueda delantera para Toyota. Incluye retenes.'],
            ['name' => 'Rodamiento de Rueda Trasera Toyota', 'category' => 'RODAMIENTOS', 'price' => 22.00, 'stock' => 28, 'description' => 'Rodamiento de rueda trasera para Toyota. Alta durabilidad.'],
            ['name' => 'Rodamiento de Rueda Nissan', 'category' => 'RODAMIENTOS', 'price' => 24.00, 'stock' => 32, 'description' => 'Rodamiento de rueda para Nissan. Calidad premium.'],

            // BOBINAS
            ['name' => 'Bobina de Encendido Toyota', 'category' => 'BOBINA', 'price' => 35.00, 'stock' => 25, 'description' => 'Bobina de encendido para Toyota. Chispa potente y constante.'],
            ['name' => 'Bobina de Encendido Nissan', 'category' => 'BOBINA', 'price' => 32.00, 'stock' => 28, 'description' => 'Bobina de encendido para Nissan. Alto rendimiento.'],
            ['name' => 'Bobina de Encendido Chevrolet', 'category' => 'BOBINA', 'price' => 28.00, 'stock' => 35, 'description' => 'Bobina de encendido para Chevrolet. Encendido preciso.'],

            // CORONA VOLANTE
            ['name' => 'Corona del Volante Toyota Corolla', 'category' => 'CORONA VOLANTE', 'price' => 120.00, 'stock' => 8, 'description' => 'Corona del volante para Toyota Corolla. Dientes de precisión.'],
            ['name' => 'Corona del Volante Nissan Sentra', 'category' => 'CORONA VOLANTE', 'price' => 125.00, 'stock' => 7, 'description' => 'Corona del volante para Nissan Sentra. Material endurecido.'],

            // CRUCETA
            ['name' => 'Cruceta Toyota Hilux', 'category' => 'CRUCETA', 'price' => 45.00, 'stock' => 15, 'description' => 'Cruceta para Toyota Hilux. Resistencia superior.'],
            ['name' => 'Cruceta Nissan Frontier', 'category' => 'CRUCETA', 'price' => 48.00, 'stock' => 12, 'description' => 'Cruceta para Nissan Frontier. Alta durabilidad.'],

            // INTERCOOLER
            ['name' => 'Intercooler Toyota Hilux 2.8L', 'category' => 'INTERCOOLER', 'price' => 280.00, 'stock' => 5, 'description' => 'Intercooler para Toyota Hilux motor 2.8L diesel. Máxima eficiencia.'],
            ['name' => 'Intercooler Nissan NP300', 'category' => 'INTERCOOLER', 'price' => 295.00, 'stock' => 4, 'description' => 'Intercooler para Nissan NP300. Diseño optimizado.'],

            // KIT DE TIEMPO
            ['name' => 'Kit de Tiempo Toyota Corolla 1.8L', 'category' => 'KIT DE TIEMPO', 'price' => 65.00, 'stock' => 15, 'description' => 'Kit completo de tiempo para Toyota Corolla. Incluye cadena, tensores y guías.'],
            ['name' => 'Kit de Tiempo Nissan Sentra 2.0L', 'category' => 'KIT DE TIEMPO', 'price' => 70.00, 'stock' => 12, 'description' => 'Kit de tiempo para Nissan Sentra. Calidad OEM.'],
            ['name' => 'Kit de Tiempo Chevrolet Aveo 1.6L', 'category' => 'KIT DE TIEMPO', 'price' => 55.00, 'stock' => 20, 'description' => 'Kit de tiempo para Chevrolet Aveo. Incluye todos los componentes.'],

            // PASTILLAS DE FRENO
            ['name' => 'Pastillas de Freno Delanteras Toyota Corolla', 'category' => 'PASTILLAS DE FRENO', 'price' => 35.00, 'stock' => 30, 'description' => 'Pastillas de freno delanteras para Toyota Corolla. Frenado seguro.'],
            ['name' => 'Pastillas de Freno Traseras Toyota Corolla', 'category' => 'PASTILLAS DE FRENO', 'price' => 28.00, 'stock' => 25, 'description' => 'Pastillas de freno traseras para Toyota Corolla. Baja generación de polvo.'],
            ['name' => 'Pastillas de Freno Delanteras Nissan Sentra', 'category' => 'PASTILLAS DE FRENO', 'price' => 38.00, 'stock' => 28, 'description' => 'Pastillas de freno delanteras para Nissan Sentra. Alto rendimiento.'],

            // TANQUE DE EXPANSIÓN
            ['name' => 'Tanque de Expansión Toyota Corolla', 'category' => 'TANQUE DE EXPANSIÓN', 'price' => 45.00, 'stock' => 15, 'description' => 'Tanque de expansión para Toyota Corolla. Incluye tapa.'],
            ['name' => 'Tanque de Expansión Nissan Sentra', 'category' => 'TANQUE DE EXPANSIÓN', 'price' => 48.00, 'stock' => 12, 'description' => 'Tanque de expansión para Nissan Sentra. Material resistente.'],
            ['name' => 'Tanque de Expansión Chevrolet Aveo', 'category' => 'TANQUE DE EXPANSIÓN', 'price' => 38.00, 'stock' => 18, 'description' => 'Tanque de expansión para Chevrolet Aveo. Fácil instalación.'],

            // TOMA DE AGUA
            ['name' => 'Toma de Agua Toyota Corolla', 'category' => 'TOMA DE AGUA', 'price' => 25.00, 'stock' => 20, 'description' => 'Toma de agua para Toyota Corolla. Incluye empaque.'],
            ['name' => 'Toma de Agua Nissan Sentra', 'category' => 'TOMA DE AGUA', 'price' => 28.00, 'stock' => 18, 'description' => 'Toma de agua para Nissan Sentra. Aluminio de calidad.'],

            // VÁLVULAS
            ['name' => 'Válvula de Admisión Toyota Corolla', 'category' => 'VÁLVULA DE ADMISIÓN', 'price' => 15.00, 'stock' => 40, 'description' => 'Válvula de admisión para Toyota Corolla. Acero inoxidable.'],
            ['name' => 'Válvula de Escape Toyota Corolla', 'category' => 'VÁLVULAS DE ESCAPE', 'price' => 18.00, 'stock' => 35, 'description' => 'Válvula de escape para Toyota Corolla. Resistente a altas temperaturas.'],
            ['name' => 'Válvula de Admisión Nissan Sentra', 'category' => 'VÁLVULA DE ADMISIÓN', 'price' => 16.00, 'stock' => 38, 'description' => 'Válvula de admisión para Nissan Sentra. Precisión dimensional.'],

            // JUEGO PISTONES
            ['name' => 'Juego de Pistones Toyota Corolla STD', 'category' => 'JUEGO PISTONES', 'price' => 120.00, 'stock' => 8, 'description' => 'Juego completo de pistones para Toyota Corolla. Medida estándar. Incluye anillos y pasadores.'],
            ['name' => 'Juego de Pistones Nissan Sentra STD', 'category' => 'JUEGO PISTONES', 'price' => 130.00, 'stock' => 6, 'description' => 'Juego de pistones para Nissan Sentra. Calidad premium.'],
            ['name' => 'Juego de Pistones Chevrolet Aveo STD', 'category' => 'JUEGO PISTONES', 'price' => 95.00, 'stock' => 10, 'description' => 'Juego de pistones para Chevrolet Aveo. Excelente relación calidad-precio.'],

            // ANILLOS
            ['name' => 'Anillos Toyota Corolla STD', 'category' => 'ANILLOS', 'price' => 35.00, 'stock' => 25, 'description' => 'Juego de anillos para Toyota Corolla. Medida estándar.'],
            ['name' => 'Anillos Nissan Sentra STD', 'category' => 'ANILLOS', 'price' => 38.00, 'stock' => 22, 'description' => 'Juego de anillos para Nissan Sentra. Alta durabilidad.'],
            ['name' => 'Anillos Chevrolet Aveo STD', 'category' => 'ANILLOS', 'price' => 28.00, 'stock' => 30, 'description' => 'Juego de anillos para Chevrolet Aveo. Sellado perfecto.'],

            // BOMBA MECÁNICA
            ['name' => 'Bomba Mecánica de Gasolina Toyota', 'category' => 'BOMBA MECÁNICA', 'price' => 42.00, 'stock' => 15, 'description' => 'Bomba mecánica de gasolina para Toyota. Presión constante.'],
            ['name' => 'Bomba Mecánica de Gasolina Nissan', 'category' => 'BOMBA MECÁNICA', 'price' => 45.00, 'stock' => 12, 'description' => 'Bomba mecánica de gasolina para Nissan. Larga vida útil.'],

            // FAN CLUTCH
            ['name' => 'Fan Clutch Toyota Hilux', 'category' => 'FAN CLUTCH', 'price' => 85.00, 'stock' => 10, 'description' => 'Fan clutch para Toyota Hilux. Control automático de ventilador.'],
            ['name' => 'Fan Clutch Nissan NP300', 'category' => 'FAN CLUTCH', 'price' => 90.00, 'stock' => 8, 'description' => 'Fan clutch para Nissan NP300. Eficiencia comprobada.'],

            // TERMINALES
            ['name' => 'Terminal de Dirección Toyota Corolla', 'category' => 'TERMINALES', 'price' => 18.00, 'stock' => 30, 'description' => 'Terminal de dirección para Toyota Corolla. Precisión en el manejo.'],
            ['name' => 'Terminal de Dirección Nissan Sentra', 'category' => 'TERMINALES', 'price' => 20.00, 'stock' => 28, 'description' => 'Terminal de dirección para Nissan Sentra. Calidad OEM.'],

            // TAQUETES
            ['name' => 'Taquete Hidráulico Toyota', 'category' => 'TAQUETES', 'price' => 12.00, 'stock' => 40, 'description' => 'Taquete hidráulico para Toyota. Silencioso y eficiente.'],
            ['name' => 'Taquete Hidráulico Nissan', 'category' => 'TAQUETES', 'price' => 14.00, 'stock' => 35, 'description' => 'Taquete hidráulico para Nissan. Larga duración.'],

            // TENSORES Y GUÍAS
            ['name' => 'Tensor de Correa Toyota Corolla', 'category' => 'TENSORES Y GUÍAS', 'price' => 35.00, 'stock' => 20, 'description' => 'Tensor de correa para Toyota Corolla. Tensión automática.'],
            ['name' => 'Guía de Cadena Toyota Corolla', 'category' => 'TENSORES Y GUÍAS', 'price' => 22.00, 'stock' => 25, 'description' => 'Guía de cadena de tiempo para Toyota Corolla.'],

            // O-RINGS
            ['name' => 'Kit O-Rings Motor Toyota', 'category' => 'O-RINGS', 'price' => 15.00, 'stock' => 50, 'description' => 'Kit completo de O-Rings para motor Toyota. Múltiples tamaños.'],
            ['name' => 'Kit O-Rings Motor Nissan', 'category' => 'O-RINGS', 'price' => 16.00, 'stock' => 45, 'description' => 'Kit de O-Rings para motor Nissan. Calidad premium.'],

            // ENFRIADOR DE ACEITE
            ['name' => 'Enfriador de Aceite Toyota Hilux', 'category' => 'ENFRIADOR ACEITE', 'price' => 95.00, 'stock' => 8, 'description' => 'Enfriador de aceite para Toyota Hilux. Máxima eficiencia térmica.'],
            ['name' => 'Enfriador de Aceite Nissan Frontier', 'category' => 'ENFRIADOR ACEITE', 'price' => 100.00, 'stock' => 6, 'description' => 'Enfriador de aceite para Nissan Frontier. Diseño compacto.'],

            // PRODUCTOS QUÍMICOS
            ['name' => 'Refrigerante Concentrado 1 Galón', 'category' => 'PRODUCTOS QUÍMICOS', 'price' => 25.00, 'stock' => 40, 'description' => 'Refrigerante concentrado de alta calidad. Protección hasta -37°C.'],
            ['name' => 'Refrigerante Pre-mezclado 1 Galón', 'category' => 'PRODUCTOS QUÍMICOS', 'price' => 18.00, 'stock' => 50, 'description' => 'Refrigerante pre-mezclado listo para usar. Protección completa.'],
            ['name' => 'Aditivo para Radiador 8oz', 'category' => 'PRODUCTOS QUÍMICOS', 'price' => 8.00, 'stock' => 60, 'description' => 'Aditivo sellador para radiador. Previene fugas menores.'],
            ['name' => 'Limpiador de Radiador 12oz', 'category' => 'PRODUCTOS QUÍMICOS', 'price' => 12.00, 'stock' => 45, 'description' => 'Limpiador interno de radiador. Elimina óxido y sedimentos.'],

            // SELLO DE ACEITE
            ['name' => 'Sello de Aceite Cigüeñal Toyota', 'category' => 'SELLO DE ACEITE', 'price' => 15.00, 'stock' => 35, 'description' => 'Sello de aceite para cigüeñal Toyota. Sellado hermético.'],
            ['name' => 'Sello de Aceite Cigüeñal Nissan', 'category' => 'SELLO DE ACEITE', 'price' => 16.00, 'stock' => 30, 'description' => 'Sello de aceite para cigüeñal Nissan. Alta durabilidad.'],

            // MUÑÓN
            ['name' => 'Muñón de Rueda Delantera Toyota', 'category' => 'MUÑÓN', 'price' => 55.00, 'stock' => 12, 'description' => 'Muñón de rueda delantera para Toyota. Incluye rodamiento.'],
            ['name' => 'Muñón de Rueda Trasera Toyota', 'category' => 'MUÑÓN', 'price' => 48.00, 'stock' => 15, 'description' => 'Muñón de rueda trasera para Toyota. Calidad OEM.'],

            // FLAUTAS
            ['name' => 'Flauta de Inyección Toyota', 'category' => 'FLAUTAS', 'price' => 85.00, 'stock' => 10, 'description' => 'Flauta de inyección para Toyota. Distribución uniforme de combustible.'],
            ['name' => 'Flauta de Inyección Nissan', 'category' => 'FLAUTAS', 'price' => 90.00, 'stock' => 8, 'description' => 'Flauta de inyección para Nissan. Alta presión.'],

            // BUJE SUSPENSIÓN
            ['name' => 'Buje de Suspensión Delantera Toyota', 'category' => 'BUJE SUSPENSIÓN', 'price' => 12.00, 'stock' => 40, 'description' => 'Buje de suspensión delantera para Toyota. Confort y estabilidad.'],
            ['name' => 'Buje de Suspensión Trasera Toyota', 'category' => 'BUJE SUSPENSIÓN', 'price' => 10.00, 'stock' => 45, 'description' => 'Buje de suspensión trasera para Toyota. Material resistente.'],

            // CLIP DE SUJECIÓN
            ['name' => 'Clip de Sujeción Manguera Radiador', 'category' => 'CLIP DE SUJECIÓN', 'price' => 3.00, 'stock' => 100, 'description' => 'Clip de sujeción para manguera de radiador. Acero inoxidable.'],
            ['name' => 'Clip de Sujeción Universal', 'category' => 'CLIP DE SUJECIÓN', 'price' => 2.00, 'stock' => 150, 'description' => 'Clip de sujeción universal. Múltiples tamaños disponibles.'],

            // GORROS DE VÁLVULAS
            ['name' => 'Gorro de Válvula Toyota', 'category' => 'GORROS DE VÁLVULAS', 'price' => 2.00, 'stock' => 100, 'description' => 'Gorro de válvula para Toyota. Sellado perfecto.'],
            ['name' => 'Gorro de Válvula Nissan', 'category' => 'GORROS DE VÁLVULAS', 'price' => 2.00, 'stock' => 100, 'description' => 'Gorro de válvula para Nissan. Material resistente.'],

            // VARILLAS
            ['name' => 'Varilla de Nivel de Aceite Toyota', 'category' => 'VARILLAS', 'price' => 15.00, 'stock' => 20, 'description' => 'Varilla de nivel de aceite para Toyota. Lectura precisa.'],
            ['name' => 'Varilla de Nivel de Aceite Nissan', 'category' => 'VARILLAS', 'price' => 16.00, 'stock' => 18, 'description' => 'Varilla de nivel de aceite para Nissan. Calidad OEM.'],

            // VÁSTAGOS
            ['name' => 'Vástago de Válvula Toyota', 'category' => 'VÁSTAGOS', 'price' => 8.00, 'stock' => 50, 'description' => 'Vástago de válvula para Toyota. Acero endurecido.'],
            ['name' => 'Vástago de Válvula Nissan', 'category' => 'VÁSTAGOS', 'price' => 9.00, 'stock' => 45, 'description' => 'Vástago de válvula para Nissan. Alta precisión.'],

            // PIÑONES
            ['name' => 'Piñón de Distribución Toyota', 'category' => 'PIÑONES', 'price' => 25.00, 'stock' => 20, 'description' => 'Piñón de distribución para Toyota. Dientes de precisión.'],
            ['name' => 'Piñón de Distribución Nissan', 'category' => 'PIÑONES', 'price' => 28.00, 'stock' => 18, 'description' => 'Piñón de distribución para Nissan. Material endurecido.'],

            // MARTILLOS
            ['name' => 'Martillo de Motor Toyota', 'category' => 'MARTILLOS', 'price' => 18.00, 'stock' => 30, 'description' => 'Martillo de motor (balancín) para Toyota. Funcionamiento suave.'],
            ['name' => 'Martillo de Motor Nissan', 'category' => 'MARTILLOS', 'price' => 20.00, 'stock' => 25, 'description' => 'Martillo de motor para Nissan. Calidad premium.'],

            // BASE DE MOTOR
            ['name' => 'Base de Motor Toyota Corolla', 'category' => 'BASE DE MOTOR', 'price' => 45.00, 'stock' => 12, 'description' => 'Base de motor para Toyota Corolla. Amortiguación de vibraciones.'],
            ['name' => 'Base de Motor Nissan Sentra', 'category' => 'BASE DE MOTOR', 'price' => 48.00, 'stock' => 10, 'description' => 'Base de motor para Nissan Sentra. Material resistente.'],

            // BASE DE CAJA
            ['name' => 'Base de Caja Toyota Corolla', 'category' => 'BASE DE CAJA', 'price' => 42.00, 'stock' => 10, 'description' => 'Base de caja de cambios para Toyota Corolla.'],
            ['name' => 'Base de Caja Nissan Sentra', 'category' => 'BASE DE CAJA', 'price' => 45.00, 'stock' => 8, 'description' => 'Base de caja de cambios para Nissan Sentra.'],

            // ARBOL DE LEVAS
            ['name' => 'Árbol de Levas Toyota Corolla', 'category' => 'ARBOL DE LEVAS', 'price' => 180.00, 'stock' => 5, 'description' => 'Árbol de levas para Toyota Corolla. Perfil optimizado.'],
            ['name' => 'Árbol de Levas Nissan Sentra', 'category' => 'ARBOL DE LEVAS', 'price' => 195.00, 'stock' => 4, 'description' => 'Árbol de levas para Nissan Sentra. Alto rendimiento.'],

            // BARRA DE DIRECCIÓN
            ['name' => 'Barra de Dirección Toyota Corolla', 'category' => 'BARRA DE DIRECCIÓN', 'price' => 120.00, 'stock' => 8, 'description' => 'Barra de dirección completa para Toyota Corolla.'],
            ['name' => 'Barra de Dirección Nissan Sentra', 'category' => 'BARRA DE DIRECCIÓN', 'price' => 130.00, 'stock' => 6, 'description' => 'Barra de dirección para Nissan Sentra. Precisión garantizada.'],

            // BUJE DE LEVA
            ['name' => 'Buje de Leva Toyota', 'category' => 'BUJE DE LEVA', 'price' => 8.00, 'stock' => 40, 'description' => 'Buje de leva para Toyota. Material de bronce.'],
            ['name' => 'Buje de Leva Nissan', 'category' => 'BUJE DE LEVA', 'price' => 9.00, 'stock' => 35, 'description' => 'Buje de leva para Nissan. Alta durabilidad.'],

            // CONCHA AXIAL
            ['name' => 'Concha Axial Toyota STD', 'category' => 'CONCHA AXIAL', 'price' => 15.00, 'stock' => 30, 'description' => 'Concha axial para Toyota. Medida estándar.'],
            ['name' => 'Concha Axial Nissan STD', 'category' => 'CONCHA AXIAL', 'price' => 16.00, 'stock' => 28, 'description' => 'Concha axial para Nissan. Calidad premium.'],

            // CONCHA BANCADA
            ['name' => 'Concha de Bancada Toyota STD', 'category' => 'CONCHA BANCADA', 'price' => 35.00, 'stock' => 20, 'description' => 'Juego de conchas de bancada para Toyota. Medida estándar.'],
            ['name' => 'Concha de Bancada Nissan STD', 'category' => 'CONCHA BANCADA', 'price' => 38.00, 'stock' => 18, 'description' => 'Juego de conchas de bancada para Nissan.'],

            // CONCHA BIELA
            ['name' => 'Concha de Biela Toyota STD', 'category' => 'CONCHA BIELA', 'price' => 25.00, 'stock' => 25, 'description' => 'Juego de conchas de biela para Toyota. Medida estándar.'],
            ['name' => 'Concha de Biela Nissan STD', 'category' => 'CONCHA BIELA', 'price' => 28.00, 'stock' => 22, 'description' => 'Juego de conchas de biela para Nissan.'],

            // EMPACADURA MÚLTIPLE
            ['name' => 'Empacadura de Múltiple Toyota', 'category' => 'EMPACADURA MÚLTIPLE', 'price' => 18.00, 'stock' => 30, 'description' => 'Empacadura de múltiple de admisión para Toyota.'],
            ['name' => 'Empacadura de Múltiple Nissan', 'category' => 'EMPACADURA MÚLTIPLE', 'price' => 20.00, 'stock' => 28, 'description' => 'Empacadura de múltiple para Nissan.'],

            // EMPACADURA TAPA VÁLVULAS
            ['name' => 'Empacadura Tapa de Válvulas Toyota', 'category' => 'EMPACADURA TAPA VÁLVULAS', 'price' => 12.00, 'stock' => 35, 'description' => 'Empacadura de tapa de válvulas para Toyota. Incluye sellos.'],
            ['name' => 'Empacadura Tapa de Válvulas Nissan', 'category' => 'EMPACADURA TAPA VÁLVULAS', 'price' => 14.00, 'stock' => 30, 'description' => 'Empacadura de tapa de válvulas para Nissan.'],

            // EMPACADURA CÁRTER
            ['name' => 'Empacadura de Cárter Toyota', 'category' => 'EMPACADURA CÁRTER', 'price' => 10.00, 'stock' => 40, 'description' => 'Empacadura de cárter para Toyota. Sellado hermético.'],
            ['name' => 'Empacadura de Cárter Nissan', 'category' => 'EMPACADURA CÁRTER', 'price' => 12.00, 'stock' => 35, 'description' => 'Empacadura de cárter para Nissan.'],

            // EMPAQUE DE ADMISIÓN
            ['name' => 'Empaque de Admisión Toyota', 'category' => 'EMPAQUE DE ADMISIÓN', 'price' => 15.00, 'stock' => 30, 'description' => 'Empaque de múltiple de admisión para Toyota.'],
            ['name' => 'Empaque de Admisión Nissan', 'category' => 'EMPAQUE DE ADMISIÓN', 'price' => 16.00, 'stock' => 28, 'description' => 'Empaque de admisión para Nissan.'],

            // ENFRIADOR TRANSMISIÓN
            ['name' => 'Enfriador de Transmisión Toyota', 'category' => 'ENFRIADOR TRANSMISIÓN', 'price' => 85.00, 'stock' => 8, 'description' => 'Enfriador de transmisión automática para Toyota.'],
            ['name' => 'Enfriador de Transmisión Nissan', 'category' => 'ENFRIADOR TRANSMISIÓN', 'price' => 90.00, 'stock' => 6, 'description' => 'Enfriador de transmisión para Nissan.'],

            // ESCAFANDRA
            ['name' => 'Escafandra Toyota Corolla', 'category' => 'ESCAFANDRA', 'price' => 55.00, 'stock' => 10, 'description' => 'Escafandra (cubre motor) para Toyota Corolla.'],
            ['name' => 'Escafandra Nissan Sentra', 'category' => 'ESCAFANDRA', 'price' => 58.00, 'stock' => 8, 'description' => 'Escafandra para Nissan Sentra.'],

            // ESTÁRTER
            ['name' => 'Estárter de Alternador Toyota', 'category' => 'ESTÁRTER ALTERNADOR', 'price' => 8.00, 'stock' => 40, 'description' => 'Estárter (cepillo) de alternador para Toyota.'],
            ['name' => 'Estárter de Bomba de Agua', 'category' => 'ESTÁRTER BOMBA AGUA', 'price' => 6.00, 'stock' => 50, 'description' => 'Estárter para bomba de agua. Universal.'],

            // ESTOPERA CAJA
            ['name' => 'Estopera de Caja Toyota', 'category' => 'ESTOPERA CAJA', 'price' => 10.00, 'stock' => 35, 'description' => 'Estopera de caja de cambios para Toyota.'],
            ['name' => 'Estopera de Caja Nissan', 'category' => 'ESTOPERA CAJA', 'price' => 12.00, 'stock' => 30, 'description' => 'Estopera de caja para Nissan.'],

            // ESTOPERA COMANDO
            ['name' => 'Estopera de Comando Toyota', 'category' => 'ESTOPERA COMANDO', 'price' => 8.00, 'stock' => 40, 'description' => 'Estopera de comando de válvulas para Toyota.'],
            ['name' => 'Estopera de Comando Nissan', 'category' => 'ESTOPERA COMANDO', 'price' => 9.00, 'stock' => 35, 'description' => 'Estopera de comando para Nissan.'],

            // ESTOPERA DIFERENCIAL
            ['name' => 'Estopera de Diferencial Toyota', 'category' => 'ESTOPERA DIFERENCIAL', 'price' => 12.00, 'stock' => 30, 'description' => 'Estopera de diferencial para Toyota.'],
            ['name' => 'Estopera de Diferencial Nissan', 'category' => 'ESTOPERA DIFERENCIAL', 'price' => 14.00, 'stock' => 25, 'description' => 'Estopera de diferencial para Nissan.'],

            // ESTOPERA MEDIA CAJA
            ['name' => 'Estopera de Media Caja Toyota', 'category' => 'ESTOPERA MEDIA CAJA', 'price' => 10.00, 'stock' => 30, 'description' => 'Estopera de media caja para Toyota.'],
            ['name' => 'Estopera de Media Caja Nissan', 'category' => 'ESTOPERA MEDIA CAJA', 'price' => 12.00, 'stock' => 28, 'description' => 'Estopera de media caja para Nissan.'],

            // ESTOPERA PIÑÓN
            ['name' => 'Estopera de Piñón Toyota', 'category' => 'ESTOPERA PIÑÓN', 'price' => 8.00, 'stock' => 40, 'description' => 'Estopera de piñón para Toyota.'],
            ['name' => 'Estopera de Piñón Nissan', 'category' => 'ESTOPERA PIÑÓN', 'price' => 9.00, 'stock' => 35, 'description' => 'Estopera de piñón para Nissan.'],

            // ESTOPERA RUEDA DELANTERA
            ['name' => 'Estopera de Rueda Delantera Toyota', 'category' => 'ESTOPERA RUEDA DELANTERA', 'price' => 10.00, 'stock' => 35, 'description' => 'Estopera de rueda delantera para Toyota.'],
            ['name' => 'Estopera de Rueda Delantera Nissan', 'category' => 'ESTOPERA RUEDA DELANTERA', 'price' => 12.00, 'stock' => 30, 'description' => 'Estopera de rueda delantera para Nissan.'],

            // ESTOPERA RUEDA TRASERA
            ['name' => 'Estopera de Rueda Trasera Toyota', 'category' => 'ESTOPERA RUEDA TRASERA', 'price' => 12.00, 'stock' => 30, 'description' => 'Estopera de rueda trasera para Toyota.'],
            ['name' => 'Estopera de Rueda Trasera Nissan', 'category' => 'ESTOPERA RUEDA TRASERA', 'price' => 14.00, 'stock' => 28, 'description' => 'Estopera de rueda trasera para Nissan.'],

            // ESTOPERA SALIDA CAJA
            ['name' => 'Estopera de Salida de Caja Toyota', 'category' => 'ESTOPERA SALIDA CAJA', 'price' => 10.00, 'stock' => 30, 'description' => 'Estopera de salida de caja para Toyota.'],
            ['name' => 'Estopera de Salida de Caja Nissan', 'category' => 'ESTOPERA SALIDA CAJA', 'price' => 12.00, 'stock' => 28, 'description' => 'Estopera de salida de caja para Nissan.'],

            // FANÓRS (Ventiladores)
            ['name' => 'Fanor (Ventilador) Toyota Corolla', 'category' => 'FANÓRS', 'price' => 65.00, 'stock' => 10, 'description' => 'Ventilador de radiador para Toyota Corolla.'],
            ['name' => 'Fanor (Ventilador) Nissan Sentra', 'category' => 'FANÓRS', 'price' => 70.00, 'stock' => 8, 'description' => 'Ventilador de radiador para Nissan Sentra.'],

            // BOQUILLAS
            ['name' => 'Boquilla de Inyector Toyota', 'category' => 'BOQUILLAS', 'price' => 25.00, 'stock' => 20, 'description' => 'Boquilla de inyector para Toyota. Spray preciso.'],
            ['name' => 'Boquilla de Inyector Nissan', 'category' => 'BOQUILLAS', 'price' => 28.00, 'stock' => 18, 'description' => 'Boquilla de inyector para Nissan.'],

            // BOQUILLAS LAVAPARABRISAS
            ['name' => 'Boquilla Lavaparabrisas Universal', 'category' => 'BOQUILLAS LAVAPARABRISAS', 'price' => 5.00, 'stock' => 50, 'description' => 'Boquilla de lavaparabrisas universal.'],
            ['name' => 'Boquilla Lavaparabrisas Toyota', 'category' => 'BOQUILLAS LAVAPARABRISAS', 'price' => 8.00, 'stock' => 40, 'description' => 'Boquilla de lavaparabrisas para Toyota.'],

            // CONCHA DE EMBRAGUE
            ['name' => 'Concha de Embrague Toyota', 'category' => 'CONCHA DE EMBRAGUE', 'price' => 45.00, 'stock' => 12, 'description' => 'Concha de embrague (collarín) para Toyota.'],
            ['name' => 'Concha de Embrague Nissan', 'category' => 'CONCHA DE EMBRAGUE', 'price' => 48.00, 'stock' => 10, 'description' => 'Concha de embrague para Nissan.'],

            // TAPA CADENA
            ['name' => 'Tapa de Cadena Toyota Corolla', 'category' => 'TAPA CADENA', 'price' => 35.00, 'stock' => 15, 'description' => 'Tapa de cadena de tiempo para Toyota Corolla.'],
            ['name' => 'Tapa de Cadena Nissan Sentra', 'category' => 'TAPA CADENA', 'price' => 38.00, 'stock' => 12, 'description' => 'Tapa de cadena para Nissan Sentra.'],

            // TAPA DE RESERVORIO
            ['name' => 'Tapa de Reservorio Toyota', 'category' => 'TAPA DE RESERVORIO', 'price' => 8.00, 'stock' => 40, 'description' => 'Tapa de reservorio de líquido para Toyota.'],
            ['name' => 'Tapa de Reservorio Nissan', 'category' => 'TAPA DE RESERVORIO', 'price' => 9.00, 'stock' => 35, 'description' => 'Tapa de reservorio para Nissan.'],

            // TOMAS DE AIRE
            ['name' => 'Toma de Aire Toyota Corolla', 'category' => 'TOMAS DE AIRE', 'price' => 22.00, 'stock' => 20, 'description' => 'Toma de aire para Toyota Corolla.'],
            ['name' => 'Toma de Aire Nissan Sentra', 'category' => 'TOMAS DE AIRE', 'price' => 25.00, 'stock' => 18, 'description' => 'Toma de aire para Nissan Sentra.'],

            // TUBO BOQUILLA
            ['name' => 'Tubo Boquilla Toyota', 'category' => 'TUBO BOQUILLA', 'price' => 15.00, 'stock' => 25, 'description' => 'Tubo de boquilla para Toyota.'],
            ['name' => 'Tubo Boquilla Nissan', 'category' => 'TUBO BOQUILLA', 'price' => 16.00, 'stock' => 22, 'description' => 'Tubo de boquilla para Nissan.'],

            // KITS DE CARETA
            ['name' => 'Kit de Careta Toyota Corolla', 'category' => 'KITS DE CARETA', 'price' => 85.00, 'stock' => 8, 'description' => 'Kit completo de careta (junta) para Toyota Corolla.'],
            ['name' => 'Kit de Careta Nissan Sentra', 'category' => 'KITS DE CARETA', 'price' => 90.00, 'stock' => 6, 'description' => 'Kit de careta para Nissan Sentra.'],

            // RADIADORES ALUMINIO
            ['name' => 'Radiador de Aluminio Toyota Corolla', 'category' => 'RADIADORES ALUMINIO', 'price' => 220.00, 'stock' => 8, 'description' => 'Radiador de aluminio de alta eficiencia para Toyota Corolla.'],
            ['name' => 'Radiador de Aluminio Nissan Sentra', 'category' => 'RADIADORES ALUMINIO', 'price' => 235.00, 'stock' => 6, 'description' => 'Radiador de aluminio para Nissan Sentra.'],

            // SELLADO QSP (PREMIUM)
            ['name' => 'Retén Cigüeñal Delantero QSP-7734', 'category' => 'ESTOPERA CIGÜEÑAL', 'price' => 12.50, 'stock' => 100, 'description' => 'Retén de cigüeñal premium QSP con tecnología de sellado dual.'],
            ['name' => 'Retén Cigüeñal Trasero QSP-8821', 'category' => 'ESTOPERA CIGÜEÑAL TRASERA', 'price' => 18.75, 'stock' => 85, 'description' => 'Sello de aceite trasero de alto rendimiento. Material: Poliacrilato.'],
            ['name' => 'Sello de Válvula Viton QSP-SV16 (Set 16pcs)', 'category' => 'GORROS DE VÁLVULAS', 'price' => 24.00, 'stock' => 150, 'description' => 'Juego de sellos de válvula fabricados en Viton original para alta temperatura.'],
            ['name' => 'Full Gasket Set Toyota 4Runner 4.0L QSP-K99', 'category' => 'KITS DE CARETA', 'price' => 145.00, 'stock' => 25, 'description' => 'Kit completo de empacaduras QSP para motor 1GR-FE. Incluye sellos y retenes.'],
            ['name' => 'Empacadura de Cámara MLS Toyota Hilux QSP-HG101', 'category' => 'EMPACADURA CULATA', 'price' => 45.00, 'stock' => 60, 'description' => 'Empacadura de culata multi-lámina de acero (MLS). Máxima compresión.'],
            ['name' => 'O-Ring Injector Kit QSP-ORK200', 'category' => 'O-RINGS', 'price' => 1.50, 'stock' => 1000, 'description' => 'Microsellos de inyectores en nitrilo de alta calidad.'],
            ['name' => 'Estopera Árbol de Levas QSP-CAM01', 'category' => 'ESTOPERA ÁRBOL LEVAS', 'price' => 7.80, 'stock' => 200, 'description' => 'Estopera de eje de levas con labios de nitrilo reforzado.'],
        ];

        foreach ($productos as $producto) {
            $category = Category::where('name', $producto['category'])->first();

            if ($category) {
                Product::create([
                    'name' => $producto['name'],
                    'slug' => Str::slug($producto['name']),
                    'sku' => strtoupper(Str::random(8)),
                    'price' => $producto['price'],
                    'cost' => $producto['price'] * 0.6,
                    'stock' => $producto['stock'],
                    'description' => $producto['description'] ?? null,
                    'category_id' => $category->id,
                    'active' => true,
                ]);
            }
        }

        $this->command->info('Productos creados exitosamente!');
    }
}
