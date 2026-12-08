{{--
  Foto pengisi kotak (pengganti <div style="background-image">): tampilannya sama (cover, tengah), tapi bisa lazy, punya alt,
  dan browser memilih ukuran yang pas dengan layar.
  Parameter: src, alt, kelas, gaya (opsional), sizes (opsional), lebar (opsional), prioritas (true = foto utama di atas), atribut (opsional, HTML mentah dari template).
--}}
@php
  $foto_alt = trim(strip_tags((string) ($alt ?? ''))) ?: ($base['company']['name'] ?? '');
  $foto_lebar = $lebar ?? [480, 800, 1200, 1600];
@endphp
@if(!empty($src))
<img src="{{ \App\Support\Gambar::webp($src, $foto_lebar[0]) }}" srcset="{{ \App\Support\Gambar::srcset($src, $foto_lebar) }}" sizes="{{ $sizes ?? '100vw' }}" alt="{{ $foto_alt }}" class="foto-cover {{ $kelas ?? '' }}" style="{{ $gaya ?? '' }}" {!! $atribut ?? '' !!} @if(!empty($prioritas)) fetchpriority="high" @else loading="lazy" decoding="async" @endif>
@else
<div class="{{ $kelas ?? '' }}" style="{{ $gaya ?? '' }}" {!! $atribut ?? '' !!}></div>
@endif
