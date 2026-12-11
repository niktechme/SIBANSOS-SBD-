{{-- Kartu berkas wizard + modal pratinjau (satu komponen bersama).
     mode="unggah" : kartu interaktif langkah 3.
     mode="baca"   : baris baca-saja langkah 4 (memakai state Alpine yang sama).
     mode="modal"  : dialog pratinjau besar, pasang SATU kali di akar form.
     Semua teks + ikon (bukan warna saja), tombol >= 44px. --}}
@props(['mode' => 'unggah', 'dokId' => '', 'nama' => '', 'wajib' => false, 'bolehPdf' => true])

@if ($mode === 'modal')
    <div
        x-show="pratinjauBesar"
        style="display: none;"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-label="Pratinjau berkas"
        @keydown.escape.window="if (pratinjauBesar) tutupPratinjau()"
    >
        <div @click="tutupPratinjau()" class="absolute inset-0 bg-black/60" aria-hidden="true"></div>
        <div class="relative flex max-h-[calc(100vh-2rem)] w-full max-w-2xl flex-col rounded border" style="background-color: var(--permukaan); border-color: var(--garis); color: var(--teks); border-radius: var(--radius);">
            <div class="flex items-center justify-between gap-2 border-b px-4 py-3" style="border-color: var(--garis);">
                <p class="truncate font-semibold" x-text="pratinjauBesar?.nama"></p>
                <button
                    type="button"
                    id="tutup-pratinjau"
                    @click="tutupPratinjau()"
                    class="inline-flex min-h-[44px] shrink-0 items-center rounded border-2 px-5 py-2 text-base font-semibold"
                    style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);"
                >Tutup</button>
            </div>
            <div class="overflow-auto p-4">
                <img x-show="pratinjauBesar?.gambar" style="display: none;" :src="pratinjauBesar?.url" :alt="'Pratinjau ' + (pratinjauBesar?.nama || 'berkas')" class="mx-auto max-h-[60vh]">
                <iframe x-show="pratinjauBesar && !pratinjauBesar.gambar" style="display: none; border-color: var(--garis)" :src="pratinjauBesar?.url" title="Pratinjau dokumen" class="h-[60vh] w-full rounded border"></iframe>
            </div>
        </div>
    </div>
@elseif ($mode === 'baca')
    <div class="flex items-start gap-3 rounded border px-3 py-2" style="border-color: var(--garis);">
        <img x-show="pratinjau['{{ $dokId }}']" style="display: none; border-color: var(--garis)" :src="pratinjau['{{ $dokId }}']" alt="Pratinjau {{ $nama }}" class="h-12 w-12 shrink-0 rounded border object-cover">
        <span x-show="infoBerkas['{{ $dokId }}'] && !pratinjau['{{ $dokId }}']" style="display: none; border-color: var(--garis);" aria-hidden="true" class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded border">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h9l5 5v15H6V2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 2v6h6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
        </span>
        <span x-show="!infoBerkas['{{ $dokId }}']" style="display: none; border-color: var(--garis);" aria-hidden="true" class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded border opacity-60">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h9l5 5v15H6V2Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="3 2"/></svg>
        </span>
        <div class="min-w-0 flex-1">
            <p class="text-[15px]">
                <strong style="color: var(--judul);">{{ $nama }}</strong>
                <span class="ml-1 inline-flex min-h-[24px] items-center rounded-full px-2 py-0.5 text-sm font-bold whitespace-nowrap" style="{{ $wajib ? 'background-color: var(--st-tolak-latar); color: var(--st-tolak-teks);' : 'border: 1px solid var(--garis); color: var(--teks);' }}">{{ $wajib ? 'Wajib' : 'Opsional' }}</span>
            </p>
            <p x-show="infoBerkas['{{ $dokId }}']" style="display: none; color: var(--teks);" class="mt-0.5 text-sm">
                <span class="block max-w-full truncate font-semibold" :title="infoBerkas['{{ $dokId }}']?.nama" x-text="infoBerkas['{{ $dokId }}']?.nama"></span>
                <span x-text="infoBerkas['{{ $dokId }}']?.dimampatkan ? ('Diperkecil dari ' + infoBerkas['{{ $dokId }}']?.asal + ' menjadi ' + infoBerkas['{{ $dokId }}']?.ukuran) : infoBerkas['{{ $dokId }}']?.ukuran"></span>
            </p>
            <p x-show="!infoBerkas['{{ $dokId }}']" class="mt-0.5 flex items-center gap-1.5 text-sm font-semibold" style="color: var(--teks);">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true" class="shrink-0"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.5"/><path d="M8 4.5V8l2.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span>Tidak diunggah{{ $wajib ? ' — wajib dilengkapi' : '' }}</span>
            </p>
            <p x-show="infoBerkas['{{ $dokId }}']" style="display: none; color: var(--st-setuju-teks);" class="mt-0.5 flex items-center gap-1.5 text-sm font-semibold">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true" class="shrink-0"><path d="m3 8.5 3.5 3.5L13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Siap dikirim.</span>
            </p>
        </div>
        <div class="flex shrink-0 flex-col gap-2">
            <button
                type="button"
                x-show="infoBerkas['{{ $dokId }}']"
                style="display: none; border-color: var(--nila); color: var(--nila); border-radius: var(--radius)"
                @click="bukaPratinjau('{{ $dokId }}')"
                class="inline-flex min-h-[44px] items-center justify-center rounded border-2 px-4 py-2 text-sm font-semibold whitespace-nowrap"
            >Lihat</button>
            <button
                type="button"
                @click="ke(3); $nextTick(() => document.getElementById('pilih-{{ $dokId }}')?.focus())"
                class="inline-flex min-h-[44px] items-center justify-center rounded border px-4 py-2 text-sm font-semibold whitespace-nowrap"
                style="border-color: var(--garis); color: var(--teks); border-radius: var(--radius);"
            >Ganti</button>
        </div>
    </div>
@else
    <div class="flex h-full flex-col rounded border p-4" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
        <p class="text-base font-semibold" style="color: var(--judul);">
            {{ $nama }}
            <span class="ml-1 inline-flex min-h-[28px] items-center rounded-full px-2.5 py-0.5 text-sm font-bold whitespace-nowrap" style="{{ $wajib ? 'background-color: var(--st-tolak-latar); color: var(--st-tolak-teks);' : 'border: 1px solid var(--garis); color: var(--teks);' }}">{{ $wajib ? 'Wajib' : 'Opsional' }}</span>
        </p>
        <p class="mt-1 text-sm" style="color: var(--teks);">Format: {{ $bolehPdf ? 'JPG, PNG, atau PDF.' : 'JPG/PNG saja.' }}</p>
        <input
            id="f-berkas-{{ $dokId }}"
            name="berkas[{{ $dokId }}]"
            type="file"
            data-berkas="{{ $dokId }}"
            data-pesan="Pilih dulu berkas {{ $nama }}."
            accept="{{ $bolehPdf ? '.jpg,.jpeg,.png,.pdf' : '.jpg,.jpeg,.png' }}"
            @change="berkasDipilih($event, '{{ $dokId }}', {{ $bolehPdf ? 'true' : 'false' }})"
            class="sr-only berkas-input-sr"
        >
        <div class="mt-3 flex items-start gap-3 text-sm" aria-live="polite" style="color: var(--teks);">
            <img x-show="pratinjau['{{ $dokId }}']" style="display: none; border-color: var(--garis)" :src="pratinjau['{{ $dokId }}']" alt="Pratinjau {{ $nama }}" class="h-16 w-16 shrink-0 rounded border object-cover">
            <span x-show="infoBerkas['{{ $dokId }}'] && !pratinjau['{{ $dokId }}']" style="display: none; border-color: var(--garis);" aria-hidden="true" class="inline-flex h-16 w-16 shrink-0 items-center justify-center rounded border">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h9l5 5v15H6V2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 2v6h6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
            </span>
            <div class="min-w-0 flex-1">
                <p x-show="!infoBerkas['{{ $dokId }}']">Belum ada berkas dipilih.</p>
                <div x-show="infoBerkas['{{ $dokId }}']" style="display: none;">
                    <p class="block max-w-full truncate font-semibold" :title="infoBerkas['{{ $dokId }}']?.nama" x-text="infoBerkas['{{ $dokId }}']?.nama"></p>
                    <p x-show="infoBerkas['{{ $dokId }}']?.dimampatkan" style="display: none;">Diperkecil dari <span x-text="infoBerkas['{{ $dokId }}']?.asal"></span> menjadi <span class="font-semibold" x-text="infoBerkas['{{ $dokId }}']?.ukuran"></span></p>
                    <p x-show="infoBerkas['{{ $dokId }}'] && !infoBerkas['{{ $dokId }}']?.dimampatkan" style="display: none;" x-text="infoBerkas['{{ $dokId }}']?.ukuran"></p>
                    <p x-show="statusBerkas['{{ $dokId }}']" style="display: none;" class="mt-1 inline-flex items-center gap-1 font-semibold">
                        <svg x-show="statusBerkas['{{ $dokId }}']?.tahap === 'siap'" style="display: none;" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m3 8.5 3.5 3.5L13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <svg x-show="statusBerkas['{{ $dokId }}']?.tahap === 'gagal'" style="display: none;" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 4 8 8M12 4l-8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <svg x-show="statusBerkas['{{ $dokId }}']?.tahap === 'memproses'" style="display: none;" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.5"/><path d="M8 4.5V8l2.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        <span x-text="statusBerkas['{{ $dokId }}']?.tahap === 'siap' ? 'Siap dikirim.' : (statusBerkas['{{ $dokId }}']?.tahap === 'gagal' ? statusBerkas['{{ $dokId }}']?.teks : 'Memproses…')"></span>
                    </p>
                    <p x-show="namaDuplikat('{{ $dokId }}')" style="display: none;" class="mt-1 flex items-start gap-1.5 font-semibold">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true" class="mt-0.5 shrink-0"><path d="M8 2 14.5 13.5h-13L8 2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M8 6.5v3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="8" cy="11.5" r="0.9" fill="currentColor"/></svg>
                        <span>File ini juga dipilih di kolom <span x-text="namaDuplikat('{{ $dokId }}')"></span>. Pastikan sudah benar.</span>
                    </p>
                </div>
            </div>
        </div>
        @if ($errors->first('berkas.'.$dokId))
            <p class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $errors->first('berkas.'.$dokId) }}</p>
        @endif
        <div class="mt-auto flex flex-wrap gap-2 pt-3">
            <label
                id="pilih-{{ $dokId }}"
                for="f-berkas-{{ $dokId }}"
                tabindex="-1"
                class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded border-2 px-4 py-2 text-base font-semibold"
                style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);"
            ><span x-text="infoBerkas['{{ $dokId }}'] ? 'Ganti berkas' : 'Pilih berkas'">Pilih berkas</span></label>
            <button
                type="button"
                x-show="infoBerkas['{{ $dokId }}']"
                style="display: none; border-color: var(--nila); color: var(--nila); border-radius: var(--radius)"
                @click="bukaPratinjau('{{ $dokId }}')"
                class="inline-flex min-h-[44px] items-center justify-center rounded border-2 px-4 py-2 text-sm font-semibold"
            >Lihat</button>
            <button
                type="button"
                x-show="infoBerkas['{{ $dokId }}']"
                style="display: none; border-color: var(--mengkudu); color: var(--mengkudu); border-radius: var(--radius)"
                @click="hapusBerkas('{{ $dokId }}', 'f-berkas-{{ $dokId }}')"
                aria-label="Hapus berkas {{ $nama }}"
                class="inline-flex min-h-[44px] items-center gap-1.5 rounded border-2 px-4 py-2 text-sm font-semibold"
            >
                <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2.5 4h11M6.5 4V2.5h3V4M4 4l.7 9.5h6.6L12 4M6.5 7v4M9.5 7v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Hapus
            </button>
        </div>
    </div>
@endif
