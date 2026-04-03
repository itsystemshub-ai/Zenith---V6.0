<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Categorías principales de Radiadores y Tanques de Venezuela
        // Basadas en el catálogo real de la empresa

        $categorias = [
            'ANILLOS',
            'ARBOL DE LEVAS',
            'BARRA DE DIRECCION',
            'BASE DE CAJA',
            'BASE DE MOTOR',
            'BOBINA',
            'BOMBA DE AGUA',
            'BOMBA MECANICA',
            'BOMBAS GASOLINA',
            'BOQUILLAS',
            'BOQUILLAS LAVAPARABRISAS',
            'BUJE DE LEVA',
            'BUJE SUSPENSION',
            'CLIP DE SUJECION',
            'COLMENAS RADIADOR',
            'CONCHA AXIAL',
            'CONCHA BANCADA',
            'CONCHA BIELA',
            'CONCHA DE EMBRAGUE',
            'CORONA VOLANTE',
            'CRUCETA',
            'EMPACADURA CULATA',
            'EMPACADURA MULTIPLE',
            'EMPACADURA TAPA VALVULAS',
            'EMPACADURA CARTER',
            'EMPAQUE DE ADMISION',
            'ENFRIADOR ACEITE',
            'ENFRIADOR TRANSMISION',
            'ESCAFANDRA',
            'ESTARTER ALTERNADOR',
            'ESTARTER BOMBA AGUA',
            'ESTARTER BOMBA DIRECCION',
            'ESTARTER DIFERENCIAL',
            'ESTARTER GUIA DE VALVULAS',
            'ESTARTER PARE NEUMATICO',
            'ESTARTER SELECTOR',
            'ESTOPERA ARBOL LEVAS',
            'ESTOPERA CAJA',
            'ESTOPERA CIGÜEÑAL',
            'ESTOPERA CIGÜEÑAL TRASERA',
            'ESTOPERA COMANDO',
            'ESTOPERA DIFERENCIAL',
            'ESTOPERA MEDIA CAJA',
            'ESTOPERA PIÑON',
            'ESTOPERA RUEDA DELANTERA',
            'ESTOPERA RUEDA TRASERA',
            'ESTOPERA SALIDA CAJA',
            'ESTOPERA SAÍDA CAJA',
            'FAN CLUTCH',
            'FANORS',
            'FILTRO DE GASOLINA',
            'FLAUTAS',
            'GORROS DE VALVULAS',
            'INTERCOOLER',
            'JUEGO PISTONES',
            'JUEGO PISTONES CON ANILLOS',
            'KIT DE TIEMPO',
            'KITS DE CARETA',
            'MARTILLOS',
            'MUÑON',
            'O-RINGS',
            'PASTILLAS DE FRENO',
            'PIÑONES',
            'PRODUCTOS QUIMICOS',
            'RADIADORES',
            'RADIADORES ALUMINIO',
            'RODAMIENTOS',
            'SELLO DE ACEITE',
            'SENSORES',
            'TANQUE DE EXPANSION',
            'TAPA CADENA',
            'TAPA DE RADIADOR',
            'TAPA DE RESERVORIO',
            'TAQUETES',
            'TENSORES Y GUIAS',
            'TERMINALES',
            'TERMOSTATO',
            'TIPO',
            'TOMA DE AGUA',
            'TOMAS DE AIRE',
            'TUBO BOQUILLA',
            'VALVULA DE ADMISION',
            'VALVULAS DE ESCAPE',
            'VARILLAS',
            'VASTAGOS',
        ];

        foreach ($categorias as $nombre) {
            Category::firstOrCreate(
                ['slug' => Str::slug($nombre)],
                ['name' => $nombre]
            );
        }

        $this->command->info('Categorías creadas exitosamente!');
    }
}
