<?php

namespace Database\Seeders;

use App\Models\Instructor;
use Illuminate\Database\Seeder;

class InstructorSeeder extends Seeder
{
    public function run(): void
    {
        $instructors = [
            [
                'name' => 'Elif Yılmaz', 'title' => 'Kıdemli İngilizce & IELTS Eğitmeni',
                'languages' => ['İngilizce'], 'experience_years' => 11,
                'certifications' => ['CELTA', 'DELTA', 'IELTS Examiner'],
                'bio' => 'Cambridge sertifikalı, 11 yıllık deneyimiyle yüzlerce öğrenciyi IELTS 7.0+ skorlara taşıdı. Konuşma odaklı, motive edici yaklaşımıyla tanınıyor.',
            ],
            [
                'name' => 'Mark Thompson', 'title' => 'Anadili İngilizce Konuşma Eğitmeni',
                'languages' => ['İngilizce'], 'experience_years' => 8,
                'certifications' => ['TESOL', 'CELTA'],
                'bio' => 'Londra doğumlu, 8 yıldır Türkiye’de yaşıyor. Doğal aksan ve akıcı konuşma kazandıran enerjik derslerin adresi.',
            ],
            [
                'name' => 'Dr. Selin Kaya', 'title' => 'Almanca Bölüm Başkanı',
                'languages' => ['Almanca', 'İngilizce'], 'experience_years' => 14,
                'certifications' => ['Goethe-Zertifikat C2', 'DaF Öğretmenliği'],
                'bio' => 'Almanya’da germanistik doktorası yaptı. Goethe ve TestDaF hazırlığında uzman, kültürel içerikli dersleriyle seviliyor.',
            ],
            [
                'name' => 'Ahmet Demir', 'title' => 'YDS / YÖKDİL Uzmanı',
                'languages' => ['İngilizce'], 'experience_years' => 9,
                'certifications' => ['ELT Yüksek Lisans', 'YDS 95+ Koçu'],
                'bio' => 'Sınav stratejileri konusunda uzman; soru tipi analizleri ve hız teknikleriyle öğrencilerini yüksek puanlara ulaştırıyor.',
            ],
            [
                'name' => 'Camille Rousseau', 'title' => 'Anadili Fransızca Eğitmeni',
                'languages' => ['Fransızca'], 'experience_years' => 7,
                'certifications' => ['FLE Öğretmenliği', 'DELF/DALF Examiner'],
                'bio' => 'Paris’li eğitmen; telaffuz atölyeleri ve sinema temelli dersleriyle Fransızcayı keyifli hale getiriyor.',
            ],
            [
                'name' => 'Burak Şahin', 'title' => 'İş İngilizcesi & Kurumsal Eğitmen',
                'languages' => ['İngilizce', 'Almanca'], 'experience_years' => 10,
                'certifications' => ['CELTA', 'Business English Cert.'],
                'bio' => 'Kurumsal eğitim deneyimiyle profesyonellere sunum, müzakere ve yazışma dili öğretiyor.',
            ],
        ];

        foreach ($instructors as $i => $data) {
            Instructor::create(array_merge($data, ['sort_order' => $i, 'is_active' => true]));
        }
    }
}
