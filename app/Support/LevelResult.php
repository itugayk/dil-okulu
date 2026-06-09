<?php

namespace App\Support;

/**
 * Seviye testi puanını CEFR seviyesine ve paket önerisine eşler.
 */
class LevelResult
{
    /** CEFR seviye tanımları. */
    public const LEVELS = [
        'A1' => 'Başlangıç',
        'A2' => 'Temel',
        'B1' => 'Orta',
        'B2' => 'Orta-İleri',
        'C1' => 'İleri',
    ];

    /**
     * Doğru sayısının toplam soruya oranına göre seviye belirler.
     */
    public static function fromScore(int $correct, int $total): array
    {
        $ratio = $total > 0 ? $correct / $total : 0;

        [$code, $packageType, $headline, $advice] = match (true) {
            $ratio < 0.25 => ['A1', 'Grup', 'Yolculuğun başındasın!', 'Sağlam bir temel için grup veya bireysel başlangıç paketleri tam sana göre.'],
            $ratio < 0.45 => ['A2', 'Grup', 'Temelleri atıyorsun.', 'Günlük konuşmaları geliştirmek için grup paketleriyle hızlanabilirsin.'],
            $ratio < 0.65 => ['B1', 'Online', 'Orta seviyedesin.', 'Akıcılığı artırmak için online + yüz yüze karma paketler ideal.'],
            $ratio < 0.85 => ['B2', 'Bireysel', 'İleri seviyeye çok yakınsın!', 'Sınav hazırlık (IELTS/TOEFL/YDS) veya bireysel paketlerle zirveye oyna.'],
            default        => ['C1', 'Bireysel', 'Mükemmel! İleri seviyedesin.', 'Sınav hazırlık ve ileri konuşma paketleriyle ustalığı tamamla.'],
        };

        return [
            'code' => $code,
            'label' => self::LEVELS[$code],
            'package_type' => $packageType,
            'headline' => $headline,
            'advice' => $advice,
            'correct' => $correct,
            'total' => $total,
            'percentage' => $total > 0 ? (int) round($ratio * 100) : 0,
        ];
    }
}
