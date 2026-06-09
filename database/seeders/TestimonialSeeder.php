<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Zeynep A.', 'role' => 'Üniversite Öğrencisi', 'language' => 'İngilizce', 'achievement' => 'IELTS 7.5', 'rating' => 5, 'is_featured' => true,
                'quote' => '6 ayda IELTS’ten 7.5 aldım! Eğitmenlerin birebir geri bildirimi ve deneme sınavları fark yarattı. Hedefim yurt dışında yüksek lisanstı, başardım.'],
            ['name' => 'Mehmet K.', 'role' => 'Yazılım Mühendisi', 'language' => 'İngilizce', 'achievement' => 'B2 → C1', 'rating' => 5, 'is_featured' => true,
                'quote' => 'İş İngilizcesi paketi sayesinde yurt dışı toplantılarda artık çok rahatım. Sunum ve müzakere dili gerçekten kariyerime katkı sağladı.'],
            ['name' => 'Ayşe T.', 'role' => 'Doktor', 'language' => 'Almanca', 'achievement' => 'Goethe B2', 'rating' => 5, 'is_featured' => true,
                'quote' => 'Almanya’da çalışmak için Goethe B2 hedefliyordum. Online esnek paketle yoğun tempoma rağmen başardım. Kültürel içerikler de çok keyifliydi.'],
            ['name' => 'Can D.', 'role' => 'Lise Öğrencisi', 'language' => 'İngilizce', 'achievement' => 'A2 → B1', 'rating' => 5, 'is_featured' => false,
                'quote' => 'Grup dersleri çok eğlenceliydi, arkadaşlarımla birlikte öğrenmek motivasyonumu artırdı. Konuşma korkumu yendim!'],
            ['name' => 'Elif S.', 'role' => 'Pazarlama Uzmanı', 'language' => 'Fransızca', 'achievement' => 'DELF B1', 'rating' => 5, 'is_featured' => false,
                'quote' => 'Sıfırdan başladım ve bir yılda DELF B1 aldım. Telaffuz atölyeleri ve sinema temelli dersler harikaydı.'],
            ['name' => 'Burak Y.', 'role' => 'Mühendis', 'language' => 'İngilizce', 'achievement' => 'YDS 88', 'rating' => 5, 'is_featured' => false,
                'quote' => 'YDS hazırlık programıyla 88 puan aldım. Soru tipi analizleri ve hız teknikleri tam ihtiyacım olan şeydi.'],
        ];

        foreach ($items as $i => $data) {
            Testimonial::create(array_merge($data, ['is_active' => true, 'sort_order' => $i]));
        }
    }
}
