{{-- Breadcrumb panel: items = [['label' =>, 'href' =>?]]. Terakhir tanpa href = posisi kini. --}}
@props(['items' => []])

<nav aria-label="Breadcrumb" class="breadcrumb">
    <ol class="flex min-h-[44px] flex-wrap items-center gap-1 text-sm">
        @foreach ($items as $i => $item)
            <li class="flex items-center gap-1">
                @if ($i > 0)
                    <span aria-hidden="true" class="opacity-60" style="color: var(--teks);">/</span>
                @endif
                @if (!empty($item['href']) && $i < count($items) - 1)
                    <a href="{{ $item['href'] }}" class="rounded underline underline-offset-4" style="color: var(--mengkudu);">{{ $item['label'] }}</a>
                @else
                    <span @if ($i === count($items) - 1) aria-current="page" @endif class="font-semibold" style="color: var(--teks);">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
