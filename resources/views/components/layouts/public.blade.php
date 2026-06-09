@props([
    'title' => null,
    'description' => 'İngilizce, Almanca ve Fransızca; genel, iş ve sınav hazırlık (IELTS, TOEFL, YDS) programları. Online ve yüz yüze, çocuktan yetişkine herkes için.',
    'jsonLd' => null,
])

<!DOCTYPE html>
<html lang="tr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' · Lingua Dil Akademisi' : 'Lingua Dil Akademisi · Dil Öğrenmenin Modern Yolu' }}</title>
    <meta name="description" content="{{ $description }}">

    <meta property="og:title" content="{{ $title ? $title . ' · Lingua Dil Akademisi' : 'Lingua Dil Akademisi' }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="tr_TR">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- JSON-LD: LanguageSchool / EducationalOrganization --}}
    <script type="application/ld+json">
    {!! $jsonLd ?? \App\Support\SiteSchema::default() !!}
    </script>
</head>
<body class="bg-white font-sans">
    <x-site.navbar />

    <main>
        {{ $slot }}
    </main>

    <x-site.footer />

    @livewireScripts
</body>
</html>
