{{-- Modal konfirmasi (Alpine): pemicu lewat slot, form POST + @method. Escape/menutup di luar membatalkan. --}}
@props(['judul', 'deskripsi', 'aksi', 'metode' => 'DELETE', 'teksTombol' => 'Ya, lanjutkan'])

<div x-data="{ buka: false, pemicu: null }" @keydown.escape.window="buka = false; if (pemicu) { pemicu.focus(); pemicu = null; }">
    <span @click="buka = true; pemicu = $event.target.closest('button, a') || $event.currentTarget" class="inline-block">{{ $pemicu }}</span>

    <template x-teleport="body">
        <div x-show="buka" class="fixed inset-0 z-50 flex items-end justify-center overflow-y-auto p-4 sm:items-center" style="display: none;" role="dialog" aria-modal="true" aria-label="{{ $judul }}">
            <div x-show="buka" @click="buka = false; if (pemicu) { pemicu.focus(); pemicu = null; }" class="absolute inset-0 bg-black/60" aria-hidden="true"></div>
            <div x-show="buka" class="relative my-auto max-h-[calc(100vh-2rem)] w-full max-w-md overflow-y-auto rounded border p-6" style="background-color: var(--permukaan); border-color: var(--garis); color: var(--teks); border-radius: var(--radius);">
                <h3 class="font-judul text-xl font-semibold" style="color: var(--judul);">{{ $judul }}</h3>
                <p class="mt-2 text-[15px]">{{ $deskripsi }}</p>
                <form method="POST" action="{{ $aksi }}" class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-end" @submit="buka = false">
                    @csrf
                    @method($metode)
                    <button type="button" @click="buka = false; if (pemicu) { pemicu.focus(); pemicu = null; }" x-init="$watch('buka', v => { if (v) $nextTick(() => $el.focus()) })" class="inline-flex min-h-[44px] items-center justify-center rounded border-2 px-5 py-2 text-base font-semibold" style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);">Batal</button>
                    <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded px-5 py-2 text-base font-semibold text-white" style="background-color: var(--mengkudu); border-radius: var(--radius);">{{ $teksTombol }}</button>
                </form>
            </div>
        </div>
    </template>
</div>
