@props(['name', 'alt', 'sizes' => '(max-width: 800px) 100vw, 50vw', 'eager' => false])
<img src="{{ asset('images/school/'.$name.'-1672.webp') }}"
     srcset="{{ asset('images/school/'.$name.'-768.webp') }} 768w, {{ asset('images/school/'.$name.'-1672.webp') }} 1672w"
     sizes="{{ $sizes }}" width="1672" height="941" alt="{{ $alt }}"
     loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async"
     @if($eager) fetchpriority="high" @endif {{ $attributes }}>
