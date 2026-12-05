<?php

namespace Database\Seeders;

use App\Enums\ServiceCategory;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $p = config('benya.default_prices');

        $services = [
            [
                'key' => 'lipo', 'name' => 'Liporeductor Intensivo', 'label' => 'Liporeductor Intensivo (10 sesiones)',
                'title' => 'Liporeductor Intensivo', 'subtitle' => 'Abdomen · cintura · 50 min',
                'category' => ServiceCategory::Corporal, 'sessions' => 10, 'price' => $p['lipo'], 'is_package' => true,
                'technology' => 'Carboxiterapia, Lipoláser y Drenaje',
                'description' => '8 tecnologías combinadas (carboxiterapia, criogel, drenaje, lipoláser y más) enfocadas en abdomen y cintura.',
                'includes' => [
                    '10 sesiones de Carboxiterapia', '10 sesiones de Gel criogénico', '10 sesiones de Drenaje linfático',
                    '10 sesiones de Gimnasia pasiva', '10 sesiones de Lipocream', '10 sesiones de Infrarrojo Láser',
                    '10 sesiones de Lipohidrolipoclasia', '02 sesiones de LipoLáser',
                ],
                'zones' => ['Abdomen', 'Cintura'],
            ],
            [
                'key' => 'carboxi', 'name' => 'Carboxiterapia corporal', 'label' => 'Carboxiterapia corporal (10 sesiones)',
                'title' => 'Carboxiterapia', 'subtitle' => 'Corporal completa',
                'category' => ServiceCategory::Corporal, 'sessions' => 10, 'price' => $p['carboxi'], 'is_package' => true,
                'technology' => 'Carboxiterapia',
                'description' => 'Reduce la grasa localizada, atenúa la celulitis y mejora la firmeza y textura de la piel.',
                'zones' => ['Abdomen y cintura', 'Espalda alta y baja', 'Piernas', 'Caderas', 'Brazos'],
            ],
            [
                'key' => 'pack1', 'name' => 'Pack Reductor 01 · Abdomen & Cintura', 'label' => 'Pack Reductor 01 · Abdomen & Cintura',
                'title' => 'Abdomen & Cintura', 'category' => ServiceCategory::Pack, 'sessions' => 5, 'price' => $p['pack1'],
                'is_package' => true, 'technology' => 'Lipoláser', 'zones' => ['abdomen', 'cintura'],
            ],
            [
                'key' => 'pack2', 'name' => 'Pack Reductor 02 · Abdomen, Cintura & Laterales', 'label' => 'Pack Reductor 02 · Abdomen, Cintura & Laterales',
                'title' => 'Abdomen, Cintura & Laterales', 'category' => ServiceCategory::Pack, 'sessions' => 6, 'price' => $p['pack2'],
                'is_package' => true, 'technology' => 'Ultracavitación y Lipoláser', 'zones' => ['abdomen', 'cintura', 'laterales'],
            ],
            [
                'key' => 'pack3', 'name' => 'Pack Reductor 03 · Espalda Total', 'label' => 'Pack Reductor 03 · Espalda Total',
                'title' => 'Espalda Total', 'category' => ServiceCategory::Pack, 'sessions' => 7, 'price' => $p['pack3'],
                'is_package' => true, 'technology' => 'Vacunterapia', 'zones' => ['espalda alta y baja'],
            ],
            [
                'key' => 'pack4', 'name' => 'Pack Reductor 04 · Espalda + Brazos', 'label' => 'Pack Reductor 04 · Espalda + Brazos',
                'title' => 'Espalda + Brazos', 'category' => ServiceCategory::Pack, 'sessions' => 8, 'price' => $p['pack4'],
                'is_package' => true, 'technology' => 'Ultracavitación y Vacunterapia', 'zones' => ['espalda alta y baja', 'brazos'],
            ],
            [
                'key' => 'facial', 'name' => 'Facial Glow', 'label' => 'Facial Glow', 'title' => 'Facial Glow Navideño',
                'category' => ServiceCategory::Facial, 'sessions' => 1, 'price' => $p['facial'], 'regular_price' => $p['facial_regular'],
                'technology' => 'Limpieza facial profunda',
                'description' => 'Limpieza facial profunda para renovar, hidratar y darle a tu piel un glow radiante en estas fiestas.',
                'includes' => [
                    'Leche limpiadora', 'Exfoliación facial', 'Punta de diamante', 'Vaporizador', 'Paleta ultrasónica',
                    'Extracción de impurezas', 'Alta frecuencia*', 'Mascarilla de colágeno', 'Máscara LED',
                    'Sérum de vitaminas', 'Hidratación facial', 'Protector solar',
                ],
            ],
            [
                'key' => 'makeup1', 'name' => 'Maquillaje de Promoción', 'label' => 'Maquillaje de Promoción',
                'category' => ServiceCategory::Makeup, 'sessions' => 1, 'price' => $p['makeup1'],
                'description' => 'Maquillaje profesional · Pestañas postizas · Preparación de piel',
            ],
            [
                'key' => 'makeup2', 'name' => 'Maquillaje + Peinado Básico', 'label' => 'Maquillaje + Peinado Básico',
                'category' => ServiceCategory::Makeup, 'sessions' => 1, 'price' => $p['makeup2'],
                'description' => 'Maquillaje profesional · Pestañas postizas · Peinado básico (recogido o semirecogido)',
            ],
        ];

        foreach ($services as $i => $service) {
            Service::query()->updateOrCreate(['key' => $service['key']], [...$service, 'sort' => $i + 1, 'is_active' => true]);
        }
    }
}
