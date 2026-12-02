@props(['src' => null, 'alt' => '', 'fallback' => 'dog'])
@php($fallbackUrl = asset("images/fallbacks/{$fallback}.svg"))
<img
    src="{{ $src ?: $fallbackUrl }}"
    alt="{{ $alt }}"
    @if($src)
        data-image-fallback="{{ $fallbackUrl }}"
        onerror="this.onerror=null;this.src=this.dataset.imageFallback"
    @endif
    {{ $attributes }}
>
