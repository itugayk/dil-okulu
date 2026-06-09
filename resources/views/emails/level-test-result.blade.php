@component('mail::message')
# Merhaba {{ $application->name }}! 🎉

Seviye testini tamamladığın için teşekkürler. İşte sonucun:

@component('mail::panel')
**Seviye:** {{ $result['code'] }} — {{ $result['label'] }}
**Skor:** {{ $result['correct'] }}/{{ $result['total'] }} doğru (%{{ $result['percentage'] }})
**Dil:** {{ $application->language }}
@endcomponent

**{{ $result['headline'] }}**

{{ $result['advice'] }}

@if($package)
## Sana Önerdiğimiz Paket: {{ $package->name }}

{{ $package->description }}

@component('mail::button', ['url' => route('register') . '?package=' . $package->id . '&language=' . urlencode($application->language)])
Hemen Kayıt Ol
@endcomponent
@endif

Sorularını yanıtlamak ve sana en uygun programı belirlemek için ekibimiz seninle iletişime geçecek.

Teşekkürler,
**Lingua Dil Akademisi**
@endcomponent
