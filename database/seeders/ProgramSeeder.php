<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            // İngilizce
            ['language' => 'İngilizce', 'category' => 'Genel', 'title' => 'Genel İngilizce', 'icon' => '🇬🇧', 'level_range' => 'A1 - C1', 'exam_type' => null, 'is_featured' => true,
                'description' => 'Konuşma, dinleme, okuma ve yazma becerilerini dengeli geliştiren, günlük hayatta özgüvenle İngilizce kullanmanı sağlayan kapsamlı program.',
                'highlights' => ['Konuşma odaklı dersler', 'Anadili İngilizce eğitmen desteği', 'A1-C1 tüm seviyeler', 'Online + yüz yüze']],
            ['language' => 'İngilizce', 'category' => 'İş', 'title' => 'İş İngilizcesi (Business English)', 'icon' => '💼', 'level_range' => 'B1 - C1', 'exam_type' => null, 'is_featured' => false,
                'description' => 'Toplantı, sunum, e-posta ve müzakere dili odaklı; kariyerinde fark yaratacak profesyonel İngilizce.',
                'highlights' => ['Sunum & toplantı dili', 'Profesyonel e-posta yazımı', 'Sektörel terminoloji', 'Mülakat hazırlığı']],
            ['language' => 'İngilizce', 'category' => 'Sınav Hazırlığı', 'title' => 'IELTS Hazırlık', 'icon' => '🎯', 'level_range' => 'B1 - C1', 'exam_type' => 'IELTS', 'is_featured' => true,
                'description' => 'Academic & General IELTS için 4 beceriye yönelik stratejiler, deneme sınavları ve birebir geri bildirim.',
                'highlights' => ['Writing & Speaking koçluğu', 'Haftalık deneme sınavı', 'Hedef skor garantili program', 'Bireysel geri bildirim']],
            ['language' => 'İngilizce', 'category' => 'Sınav Hazırlığı', 'title' => 'TOEFL Hazırlık', 'icon' => '📊', 'level_range' => 'B1 - C1', 'exam_type' => 'TOEFL', 'is_featured' => false,
                'description' => 'TOEFL iBT formatına özel pratik, zaman yönetimi ve akademik İngilizce becerileri.',
                'highlights' => ['iBT formatına uygun pratik', 'Akademik kelime hazinesi', 'Not alma teknikleri', 'Tam deneme sınavları']],
            ['language' => 'İngilizce', 'category' => 'Sınav Hazırlığı', 'title' => 'YDS / YÖKDİL Hazırlık', 'icon' => '🇹🇷', 'level_range' => 'A2 - C1', 'exam_type' => 'YDS', 'is_featured' => false,
                'description' => 'YDS, e-YDS ve YÖKDİL için soru tipleri, gramer ve okuma stratejileriyle yüksek puan hedefi.',
                'highlights' => ['Soru tipi analizleri', 'Gramer & kelime kampı', 'Okuma hız teknikleri', 'Geçmiş sınav çözümleri']],

            // Almanca
            ['language' => 'Almanca', 'category' => 'Genel', 'title' => 'Genel Almanca', 'icon' => '🇩🇪', 'level_range' => 'A1 - C1', 'exam_type' => null, 'is_featured' => true,
                'description' => 'Sıfırdan başlayanlar için Almancayı adım adım; günlük konuşmadan akıcı iletişime taşıyan program.',
                'highlights' => ['A1’den C1’e kademeli', 'Goethe formatına uygun', 'Konuşma kulüpleri', 'Kültürel içerikler']],
            ['language' => 'Almanca', 'category' => 'İş', 'title' => 'İş Almancası', 'icon' => '🏢', 'level_range' => 'B1 - C1', 'exam_type' => null, 'is_featured' => false,
                'description' => 'Almanya’da iş ve kariyer için profesyonel Almanca: yazışma, toplantı ve sektörel dil.',
                'highlights' => ['İş yazışmaları', 'Telefon & toplantı dili', 'CV & mülakat', 'Sektörel terimler']],
            ['language' => 'Almanca', 'category' => 'Sınav Hazırlığı', 'title' => 'Goethe / TestDaF Hazırlık', 'icon' => '🎓', 'level_range' => 'A2 - C1', 'exam_type' => 'Goethe', 'is_featured' => false,
                'description' => 'Goethe-Zertifikat ve TestDaF sınavları için stratejik hazırlık ve deneme sınavları.',
                'highlights' => ['Sınav formatı pratiği', 'Yazma & konuşma koçluğu', 'Deneme sınavları', 'Bireysel geri bildirim']],

            // Fransızca
            ['language' => 'Fransızca', 'category' => 'Genel', 'title' => 'Genel Fransızca', 'icon' => '🇫🇷', 'level_range' => 'A1 - C1', 'exam_type' => null, 'is_featured' => true,
                'description' => 'Fransızcanın zarafetini keşfet; telaffuzdan akıcı konuşmaya keyifli ve etkili bir öğrenme yolculuğu.',
                'highlights' => ['Telaffuz atölyeleri', 'DELF/DALF uyumlu', 'Kültür & sinema içerikleri', 'Konuşma pratiği']],
            ['language' => 'Fransızca', 'category' => 'Sınav Hazırlığı', 'title' => 'DELF / DALF Hazırlık', 'icon' => '🗼', 'level_range' => 'A2 - C1', 'exam_type' => 'DELF', 'is_featured' => false,
                'description' => 'DELF ve DALF sertifika sınavları için dört beceriye yönelik hedef odaklı hazırlık.',
                'highlights' => ['Sınav stratejileri', 'Yazma & konuşma pratiği', 'Deneme sınavları', 'Birebir geri bildirim']],
        ];

        foreach ($programs as $i => $data) {
            Program::create(array_merge($data, ['sort_order' => $i, 'is_active' => true]));
        }
    }
}
