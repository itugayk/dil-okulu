<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Grup Paketi', 'type' => 'Grup', 'price' => 2490, 'price_period' => 'aylık',
                'duration' => '8 hafta', 'lessons_info' => 'Haftada 3 ders · 4-8 kişilik grup', 'quota' => 8,
                'level_recommendation' => 'A1 - B2', 'is_popular' => false,
                'description' => 'Aynı seviyedeki arkadaşlarınla motive edici, ekonomik ve sosyal bir öğrenme deneyimi.',
                'features' => ['4-8 kişilik küçük gruplar', 'Haftada 3 canlı ders', 'Seviye testi & yerleştirme', 'Dijital ders materyalleri', 'Konuşma kulübü erişimi'],
            ],
            [
                'name' => 'Online Esnek Paket', 'type' => 'Online', 'price' => 1890, 'price_period' => 'aylık',
                'duration' => 'Esnek', 'lessons_info' => 'Haftada 2-4 ders · canlı online', 'quota' => 12,
                'level_recommendation' => 'A1 - C1', 'is_popular' => true,
                'description' => 'Nerede olursan ol, esnek saatlerle canlı online derslerde öğrenmenin keyfini çıkar.',
                'features' => ['Esnek ders saatleri', 'Canlı online sınıflar', 'Ders kayıtlarına erişim', 'Mobil uyumlu platform', 'Haftalık ödev geri bildirimi', 'Konuşma kulübü erişimi'],
            ],
            [
                'name' => 'Bireysel (1-1) Paket', 'type' => 'Bireysel', 'price' => 4990, 'price_period' => 'aylık',
                'duration' => 'Esnek', 'lessons_info' => 'Haftada 2-3 birebir ders', 'quota' => 1,
                'level_recommendation' => 'A1 - C1', 'is_popular' => false,
                'description' => 'Tamamen sana özel müfredat, esnek saatler ve hızlı ilerleme için birebir özel ders.',
                'features' => ['%100 kişiye özel müfredat', 'Birebir eğitmen', 'Esnek & yoğunlaştırılmış program', 'Sınav hazırlığına uygun', 'Detaylı ilerleme raporu', 'Öncelikli destek'],
            ],
        ];

        foreach ($packages as $i => $data) {
            Package::create(array_merge($data, ['sort_order' => $i, 'is_active' => true]));
        }
    }
}
