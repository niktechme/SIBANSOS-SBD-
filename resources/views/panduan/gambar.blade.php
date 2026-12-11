{{-- Gambar panduan: pakai tangkapan asli bila ada, kalau tidak tampilkan
     bingkai penanda. Berkas: docs/tangkapan/<nama file>. --}}
@props(['file' => '', 'judul' => '', 'cara' => ''])

@php
    $path = base_path('docs/tangkapan/'.$file);
@endphp

@if ($file !== '' && is_file($path))
    <p style="text-align: center; font-size: 12px; color: #1b2a49;"><b>{{ $judul }}</b></p>
    <p style="text-align: center;"><img src="data:image/png;base64,{{ base64_encode(file_get_contents($path)) }}" style="width: 100%; border: 1px solid #ddd2bd;"></p>
@else
    <div class="ss"><b>[{{ $judul }} — belum ada tangkapan asli]</b><span>{{ $cara }}</span></div>
@endif
