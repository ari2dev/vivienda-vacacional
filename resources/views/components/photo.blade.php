@props(['file', 'alt' => '', 'sizes' => '100vw', 'eager' => false])

@php
    $name = pathinfo($file, PATHINFO_FILENAME);
    $optimized = file_exists(public_path("images/web/{$name}-1200.webp"));
@endphp

<img
    @if ($optimized)
        src="{{ asset("images/web/{$name}-1200.webp") }}"
        srcset="{{ collect([640, 1200, 2000])->map(fn (int $width) => asset("images/web/{$name}-{$width}.webp")." {$width}w")->implode(', ') }}"
        sizes="{{ $sizes }}"
    @else
        src="{{ asset("images/{$file}") }}"
    @endif
    alt="{{ $alt }}" width="3" height="4" decoding="async"
    @if ($eager) fetchpriority="high" @else loading="lazy" @endif
    {{ $attributes }}>
