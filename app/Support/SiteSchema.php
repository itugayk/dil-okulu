<?php

namespace App\Support;

class SiteSchema
{
    /**
     * Varsayılan LanguageSchool / EducationalOrganization JSON-LD çıktısı.
     */
    public static function default(): string
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => ['EducationalOrganization', 'LanguageSchool'],
            'name' => 'Lingua Dil Akademisi',
            'description' => 'İngilizce, Almanca ve Fransızca dil eğitimi; genel, iş ve sınav hazırlık (IELTS, TOEFL, YDS) programları. Online ve yüz yüze.',
            'url' => config('app.url'),
            'logo' => config('app.url') . '/favicon.svg',
            'email' => 'merhaba@lingua-akademi.com',
            'telephone' => '+90 212 000 00 00',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Bağdat Caddesi No:123',
                'addressLocality' => 'İstanbul',
                'addressCountry' => 'TR',
            ],
            'sameAs' => [
                'https://instagram.com/linguaakademi',
                'https://facebook.com/linguaakademi',
                'https://youtube.com/@linguaakademi',
            ],
            'knowsLanguage' => ['İngilizce', 'Almanca', 'Fransızca'],
            'areaServed' => 'TR',
        ];

        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
