@component('mail::message')
# Merhaba {{ $application->name }}!

Başvurunu aldık, ilgin için teşekkür ederiz. 🌍

@component('mail::panel')
**İlgilendiğin Dil:** {{ $application->language ?? '—' }}
@if($application->package)**Paket:** {{ $application->package->name }}@endif
**Tercih:** {{ $application->preferred_mode ?? '—' }}
@endcomponent

Danışmanlarımız en kısa sürede seninle iletişime geçerek sana en uygun programı planlayacak.

Bu sırada ücretsiz **seviye testimizi** çözerek hangi seviyede olduğunu öğrenebilirsin:

@component('mail::button', ['url' => route('level-test')])
Ücretsiz Seviye Testi
@endcomponent

Görüşmek üzere,
**Lingua Dil Akademisi**
@endcomponent
