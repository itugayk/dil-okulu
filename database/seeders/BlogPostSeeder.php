<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Yabancı Dil Öğrenmenin En Etkili 7 Yöntemi',
                'category' => 'Öğrenme İpuçları', 'author' => 'Elif Yılmaz', 'reading_minutes' => 5,
                'excerpt' => 'Bilimsel olarak kanıtlanmış tekniklerle dil öğrenme sürecini hızlandırın. İşte günlük rutininize ekleyebileceğiniz 7 pratik yöntem.',
                'body' => "Dil öğrenmek bir maraton, sprint değil. Ancak doğru tekniklerle bu maratonu çok daha keyifli ve verimli hale getirebilirsiniz.\n\n## 1. Her gün az ama düzenli çalışın\nGünde 20 dakika düzenli çalışmak, haftada bir 3 saat çalışmaktan çok daha etkilidir. Beyin tekrar ve süreklilikle öğrenir.\n\n## 2. Aktif konuşma pratiği yapın\nKelime ezberlemek yetmez. Öğrendiklerinizi konuşma kulüplerinde, eğitmenlerinizle veya dil partnerlerinizle aktif kullanın.\n\n## 3. Dili hayatınıza entegre edin\nTelefonunuzun dilini değiştirin, sevdiğiniz dizileri altyazılı izleyin, podcast dinleyin.\n\n## 4. Hata yapmaktan korkmayın\nHatalar öğrenmenin doğal parçasıdır. Konuşmaya cesaret eden öğrenciler en hızlı ilerleyenlerdir.\n\n## 5. Hedef belirleyin\nNet, ölçülebilir hedefler (örneğin 'IELTS 7.0') motivasyonunuzu yüksek tutar.\n\n## 6. Aralıklı tekrar (spaced repetition) kullanın\nKelime kartları ve uygulamalarla öğrendiklerinizi belirli aralıklarla tekrarlayın.\n\n## 7. Eğlenin!\nSevdiğiniz konularda içerik tüketin. Öğrenme keyifli olduğunda kalıcı olur.",
            ],
            [
                'title' => 'IELTS’te 7.0 Almak İçin Speaking Stratejileri',
                'category' => 'Sınav Hazırlığı', 'author' => 'Elif Yılmaz', 'reading_minutes' => 6,
                'excerpt' => 'IELTS Speaking bölümünde yüksek skor almanın püf noktaları: akıcılık, kelime çeşitliliği ve telaffuz üzerine uzman tavsiyeleri.',
                'body' => "IELTS Speaking birçok adayın en çok zorlandığı bölüm. Ancak doğru stratejilerle 7.0 ve üzeri ulaşılabilir bir hedef.\n\n## Akıcılık (Fluency) en önemli kriter\nDuraksamadan, doğal bir akışla konuşmak puanınızı doğrudan etkiler. Düşünme sürenizi 'Well, that's an interesting question...' gibi kalıplarla yönetin.\n\n## Kelime çeşitliliği gösterin\nAynı kelimeyi tekrar etmek yerine eş anlamlılar kullanın. 'good' yerine 'beneficial', 'remarkable', 'worthwhile'.\n\n## Cevaplarınızı genişletin\nKısa cevaplar düşük puan getirir. Her cevabı örnek ve açıklamayla destekleyin.\n\n## Telaffuz ve tonlama\nMükemmel aksan gerekmez; anlaşılır olmak ve doğru vurgu yeterlidir.\n\nDüzenli deneme sınavları ve birebir geri bildirimle bu becerileri hızla geliştirebilirsiniz.",
            ],
            [
                'title' => 'Almanca mı, Fransızca mı? Hangi Dili Öğrenmeli?',
                'category' => 'Rehber', 'author' => 'Dr. Selin Kaya', 'reading_minutes' => 4,
                'excerpt' => 'Kariyer hedefleriniz, ilgi alanlarınız ve fırsatlar açısından Almanca ile Fransızcayı karşılaştırdık.',
                'body' => "İkinci bir yabancı dil seçerken kararsız mısınız? İşte size yol gösterecek bir karşılaştırma.\n\n## Almanca: Kariyer ve mühendislik\nAvrupa'nın en büyük ekonomisi Almanya, mühendis ve sağlık çalışanları için büyük fırsatlar sunar. Almanca, iş dünyasında güçlü bir avantajdır.\n\n## Fransızca: Kültür ve diplomasi\nFransızca, 5 kıtada konuşulan bir dünya dili. Sanat, moda, gastronomi ve uluslararası diplomaside öne çıkar.\n\n## Zorluk açısından\nİkisi de Türk öğrenciler için benzer zorlukta. Almanca gramer odaklı, Fransızca telaffuz odaklı zorluklar içerir.\n\n## Karar verirken\nKariyer hedefiniz Almanya/Avusturya ise Almanca; kültür, sanat veya Afrika/Kanada fırsatları ilginizi çekiyorsa Fransızca ideal.",
            ],
            [
                'title' => 'Konuşma Korkusunu Yenmenin 5 Yolu',
                'category' => 'Motivasyon', 'author' => 'Mark Thompson', 'reading_minutes' => 4,
                'excerpt' => 'Yabancı dilde konuşurken hissedilen kaygıyı yenmek mümkün. İşte özgüvenle konuşmaya başlamanın 5 etkili yolu.',
                'body' => "Birçok öğrenci dili anlar ama konuşmaya gelince donar. Bu çok yaygın ve aşılabilir bir durum.\n\n## 1. Mükemmeliyetçiliği bırakın\nAmaç hatasız konuşmak değil, iletişim kurmak. Anadili konuşanlar bile hata yapar.\n\n## 2. Güvenli bir ortamda başlayın\nKonuşma kulüpleri ve küçük gruplar, hata yapma korkusunu azaltır.\n\n## 3. Kendinizi kaydedin\nKonuşmanızı kaydedip dinlemek, gelişiminizi görmenizi sağlar.\n\n## 4. Hazır kalıplar öğrenin\nGünlük konuşma kalıpları, akıcılığa hızlı katkı sağlar.\n\n## 5. Düzenli pratik yapın\nKonuşma bir kas gibidir; ne kadar çalıştırırsanız o kadar güçlenir.",
            ],
            [
                'title' => 'Online mı, Yüz Yüze mi? Dil Eğitiminde Doğru Seçim',
                'category' => 'Rehber', 'author' => 'Burak Şahin', 'reading_minutes' => 3,
                'excerpt' => 'Her iki öğrenme modelinin avantajlarını karşılaştırdık. Size en uygun olanı seçmenize yardımcı olalım.',
                'body' => "Pandemiyle hızlanan online eğitim artık yüz yüze kadar etkili. Peki hangisi size uygun?\n\n## Online eğitimin avantajları\n- Zaman ve mekândan bağımsızlık\n- Ders kayıtlarına erişim\n- Daha ekonomik seçenekler\n\n## Yüz yüze eğitimin avantajları\n- Yüksek sosyal etkileşim\n- Doğrudan motivasyon\n- Anında geri bildirim\n\n## Karma model: En iyisi\nGünümüzde en etkili yöntem, online esnekliği yüz yüze etkileşimle birleştiren karma (hybrid) modeldir. Lingua olarak her iki modeli de sunuyoruz.",
            ],
        ];

        foreach ($posts as $i => $data) {
            BlogPost::create(array_merge($data, [
                'is_published' => true,
                'published_at' => now()->subDays(($i + 1) * 4),
            ]));
        }
    }
}
