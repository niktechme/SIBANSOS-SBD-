{{-- Teks hasil di atas tabel: "Menampilkan X ..." + "sesuai filter" bila aktif. --}}
@props(['paginator', 'satuan' => 'data'])

@php
    $filterAktif = collect(request()->query())
        ->except(['page', 'per_halaman', 'sortir', 'arah', 'status', 'tab'])
        ->filter(fn ($v): bool => $v !== null && $v !== '' && $v !== [])
        ->isNotEmpty();
@endphp

<p class="mb-2 text-sm" style="color: var(--teks);" role="status">
    @if ($paginator->total() === 0)
        Tidak ada {{ $satuan }} yang cocok{{ $filterAktif ? ' sesuai filter.' : '.' }}
    @elseif ($paginator->total() === 1)
        Menampilkan 1 {{ $satuan }}{{ $filterAktif ? ' sesuai filter.' : '.' }}
    @else
        Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $satuan }}{{ $filterAktif ? ' sesuai filter.' : '.' }}
    @endif
</p>
