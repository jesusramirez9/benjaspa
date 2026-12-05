<?php

namespace Database\Seeders;

use App\Models\BeforeAfter;
use App\Models\CareGuide;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $ids = Service::query()->pluck('id', 'key');
        $pick = fn (array $keys) => collect($keys)->map(fn ($k) => $ids[$k] ?? null)->filter()->values()->all();

        $guides = [
            ['title' => 'Carboxiterapia', 'technology' => 'Carboxiterapia', 'service_ids' => $pick(['carboxi', 'lipo']), 'items' => [
                'Toma al menos 2 litros de agua al día.',
                'Evita baños calientes, sauna o sol directo por 24 horas.',
                'Es normal sentir leve calor o ver pequeños moretones; desaparecen en días.',
                'Realiza actividad física para potenciar los resultados.',
            ]],
            ['title' => 'Lipoláser y Ultracavitación', 'technology' => 'Lipoláser · Ultracavitación', 'service_ids' => $pick(['lipo', 'pack1', 'pack2', 'pack4']), 'items' => [
                'Camina o haz ejercicio suave hasta 48 horas después.',
                'Hidrátate bien para eliminar la grasa movilizada.',
                'Reduce harinas, azúcares, alcohol y frituras durante tu tratamiento.',
                'Evita comidas pesadas justo antes de la sesión.',
            ]],
            ['title' => 'Vacunterapia y Drenaje', 'technology' => 'Vacunterapia · Drenaje linfático', 'service_ids' => $pick(['pack3', 'pack4', 'lipo']), 'items' => [
                'Usa ropa cómoda y holgada después de la sesión.',
                'Disminuye la sal para evitar retención de líquidos.',
                'Bebe agua o infusiones sin azúcar.',
                'Respeta el calendario de sesiones para mejores resultados.',
            ]],
            ['title' => 'Facial Glow', 'technology' => 'Facial', 'service_ids' => $pick(['facial']), 'items' => [
                'No te maquilles por 12 horas.',
                'Usa protector solar todos los días.',
                'Evita exfoliantes y ácidos por 3 días.',
                'Hidrata tu piel mañana y noche.',
            ]],
        ];

        foreach ($guides as $i => $guide) {
            CareGuide::query()->updateOrCreate(['title' => $guide['title']], [...$guide, 'sort' => $i + 1]);
        }

        if (Testimonial::query()->doesntExist()) {
            $testimonials = [
                ['Liporeductor Intensivo', '[Reseña real de una clienta sobre el Liporeductor Intensivo]'],
                ['Pack Reductor', '[Reseña real de una clienta sobre un Pack Reductor]'],
                ['Studio Makeup', '[Reseña real de una clienta sobre el maquillaje o facial]'],
            ];

            foreach ($testimonials as $i => [$treatment, $quote]) {
                Testimonial::query()->create([
                    'client_name' => 'Nombre de clienta',
                    'treatment' => $treatment,
                    'quote' => $quote,
                    'rating' => 5,
                    'sort' => $i + 1,
                ]);
            }
        }

        if (BeforeAfter::query()->doesntExist()) {
            $items = [
                ['lipo', 'Liporeductor Intensivo', '10 sesiones'],
                ['carboxi', 'Carboxiterapia corporal', '10 sesiones'],
                ['facial', 'Facial Glow', '1 sesión'],
            ];

            foreach ($items as $i => [$key, $title, $detail]) {
                BeforeAfter::query()->create([
                    'service_id' => $ids[$key] ?? null,
                    'title' => $title,
                    'detail' => $detail,
                    'sort' => $i + 1,
                ]);
            }
        }
    }
}
