{{-- Gambar panduan: pakai tangkapan asli bila ada, kalau tidak tampilkan
     bingkai penanda. Berkas: docs/tangkapan/<nama file>.
     Kelas .gambar diatur di CSS dokumen pemanggil (page-break-inside: avoid,
     gambar selebar halaman) agar tangkapan tidak terpotong antarhalaman. --}}
@props(['file' => '', 'judul' => '', 'cara' => ''])

@php
    $path = base_path('docs/tangkapan/'.$file);
@endphp

@if ($file !== '' && is_file($path))
    <div class="gambar">
        <p class="gambar-judul"><b>{{ $judul }}</b></p>
        <p class="gambar-bingkai"><img src="data:image/png;base64,{{ base64_encode(file_get_contents($path)) }}" alt="{{ $judul }}"></p>
    </div>
@else
    <div class="ss"><b>[{{ $judul }} — belum ada tangkapan asli]</b><span>{{ $cara }}</span></div>
@endif
