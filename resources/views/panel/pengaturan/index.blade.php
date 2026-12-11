{{-- Pengaturan aplikasi (khusus Administrator). Lima tab, satu form per tab. --}}
@extends('layouts.panel')

@section('title', 'Pengaturan')
@section('menu-aktif', 'pengaturan')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Pengaturan']]" />
@endsection

@php
    $val = fn (string $kunci) => $nilai[$kunci]['nilai'] ?? null;
    $items = [];
    foreach (\App\Support\Pengaturan::TAB as $k => $label) {
        $items[] = ['label' => $label, 'href' => route('panel.pengaturan.index', ['tab' => $k]), 'aktif' => $tab === $k];
    }
@endphp

@section('konten')
    <div class="mb-4">
        <h1 class="font-judul text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Pengaturan</h1>
        <p class="mt-1 text-sm" style="color: var(--teks);">Berlaku langsung ke portal, panel, dan laporan. Setiap perubahan tercatat di log aktivitas.</p>
    </div>

    <x-panel.tabs :items="$items" />

    @if ($errors->has('tab'))
        <p role="alert" class="mb-4 rounded border-l-4 p-4 font-semibold" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks); border-radius: var(--radius);">{{ $errors->first('tab') }}</p>
    @endif

    @if ($tab === 'identitas')
        <x-ui.card judul="Identitas Instansi">
            <form method="POST" action="{{ route('panel.pengaturan.update') }}" enctype="multipart/form-data" class="grid gap-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="tab" value="identitas">
                <x-ui.input nama="app_nama" label="Nama aplikasi" :wajib="true" :nilai="$val('app.nama')" maxlength="60" />
                <x-ui.input nama="instansi_nama" label="Nama dinas/instansi" :wajib="true" :nilai="$val('instansi.nama')" maxlength="120" />
                <x-panel.field nama="instansi_alamat" label="Alamat instansi" hint="Tampil di footer portal dan kop laporan.">
                    <textarea id="p-instansi_alamat" name="instansi_alamat" rows="2" maxlength="255" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: {{ $errors->first('instansi_alamat') ? 'var(--mengkudu)' : 'var(--garis)' }}; border-radius: var(--radius);">{{ old('instansi_alamat', $val('instansi.alamat')) }}</textarea>
                </x-panel.field>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.input nama="instansi_telepon" label="Telepon instansi" :nilai="$val('instansi.telepon')" maxlength="20" />
                    <x-ui.input nama="instansi_email" label="Email instansi" type="email" :nilai="$val('instansi.email')" maxlength="160" />
                </div>
                <x-panel.field nama="logo" label="Logo instansi" hint="PNG atau JPG asli, maksimal 1 MB. SVG tidak diterima. Tampil di header portal, sidebar, dan halaman masuk.">
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="Pratinjau logo instansi" class="mb-2 h-16 w-16 rounded object-contain" style="background-color: var(--emas-lontar); border-radius: var(--radius);">
                        @if (! $storageTertaut)
                            <p role="alert" class="mb-2 rounded border-l-4 p-3 text-sm font-semibold" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks); border-radius: var(--radius);">Logo sudah tersimpan, tetapi tautan storage publik belum dibuat sehingga gambar tidak tampil. Jalankan <code>php artisan storage:link</code> di server lalu muat ulang halaman.</p>
                        @endif
                    @else
                        <p class="mb-2 text-sm" style="color: var(--teks);">Saat ini memakai logo bawaan.</p>
                    @endif
                    <input id="p-logo" name="logo" type="file" accept=".png,.jpg,.jpeg" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: {{ $errors->first('logo') ? 'var(--mengkudu)' : 'var(--garis)' }}; border-radius: var(--radius);">
                </x-panel.field>
                <div><x-ui.button>Simpan identitas</x-ui.button></div>
            </form>
            @if ($logoUrl)
                <div class="mt-4 border-t pt-4" style="border-color: var(--garis);">
                    <x-panel.modal
                        judul="Hapus logo instansi?"
                        deskripsi="Logo kembali ke bawaan. Berkas logo yang diunggah ikut dihapus."
                        :aksi="route('panel.pengaturan.logo.hapus')"
                        teksTombol="Ya, hapus logo"
                    >
                        <x-slot:pemicu>
                            <button type="button" x-show="true" class="inline-flex min-h-[44px] items-center gap-1.5 rounded border-2 px-5 py-2 text-base font-semibold" style="display: none; border-color: var(--mengkudu); color: var(--mengkudu); border-radius: var(--radius);">Hapus logo</button>
                            <noscript>
                                <a href="{{ route('panel.konfirmasi-hapus', ['aksi' => route('panel.pengaturan.logo.hapus'), 'judul' => 'Hapus logo instansi?', 'deskripsi' => 'Logo kembali ke bawaan.', 'kembali' => route('panel.pengaturan.index', ['tab' => 'identitas'])]) }}" class="inline-flex min-h-[44px] items-center rounded border-2 px-5 py-2 text-base font-semibold" style="border-color: var(--mengkudu); color: var(--mengkudu); border-radius: var(--radius);">Hapus logo (tanpa JS)</a>
                            </noscript>
                        </x-slot:pemicu>
                    </x-panel.modal>
                </div>
            @endif
        </x-ui.card>
    @elseif ($tab === 'penandatangan')
        <x-ui.card judul="Penandatangan Laporan">
            <form method="POST" action="{{ route('panel.pengaturan.update') }}" class="grid gap-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="tab" value="penandatangan">
                <x-ui.input nama="ttd_nama" label="Nama penandatangan" :nilai="$val('laporan.penandatangan_nama')" maxlength="120" />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.input nama="ttd_jabatan" label="Jabatan" :nilai="$val('laporan.penandatangan_jabatan')" maxlength="120" />
                    <x-ui.input nama="ttd_nip" label="NIP (18 angka)" :nilai="$val('laporan.penandatangan_nip')" inputmode="numeric" maxlength="18" />
                </div>
                <div><x-ui.button>Simpan penandatangan</x-ui.button></div>
            </form>
        </x-ui.card>
    @elseif ($tab === 'aturan')
        <x-ui.card judul="Aturan Layanan">
            <form method="POST" action="{{ route('panel.pengaturan.update') }}" class="grid gap-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="tab" value="aturan">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.input nama="sla_peringatan" label="SLA peringatan (hari)" type="number" :wajib="true" :nilai="$val('sla.peringatan_hari')" />
                    <x-ui.input nama="sla_terlambat" label="SLA terlambat (hari)" type="number" :wajib="true" :nilai="$val('sla.terlambat_hari')" />
                </div>
                <p class="rounded border p-3 text-sm" style="background-color: var(--latar); border-color: var(--garis); color: var(--teks); border-radius: var(--radius);" role="note">
                    <strong>Keputusan: hari kalender.</strong> Batas dihitung dari tanggal masuk memakai selisih hari kalender
                    (Sabtu, Minggu, dan libur ikut terhitung) — bukan hari kerja. Pengajuan non-final yang umurnya
                    mencapai batas peringatan bertanda "Menunggu N hari", mencapai batas terlambat bertanda "Terlambat N hari".
                </p>
                <x-ui.input nama="berkas_maks_mb" label="Batas ukuran unggahan (MB)" type="number" :wajib="true" :nilai="$val('berkas.maks_mb')" />
                <div><x-ui.button>Simpan aturan</x-ui.button></div>
            </form>
        </x-ui.card>
    @elseif ($tab === 'kontak')
        <x-ui.card judul="Kontak Bantuan">
            <form method="POST" action="{{ route('panel.pengaturan.update') }}" class="grid gap-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="tab" value="kontak">
                <x-ui.input nama="bantuan_wa" label="Nomor WhatsApp bantuan" :nilai="$val('bantuan.whatsapp')" inputmode="tel" maxlength="16" />
                <x-ui.input nama="bantuan_telepon" label="Telepon bantuan" :nilai="$val('bantuan.telepon')" inputmode="tel" maxlength="20" />
                <div><x-ui.button>Simpan kontak</x-ui.button></div>
            </form>
        </x-ui.card>
    @else
        <x-ui.card judul="Layanan">
            <form method="POST" action="{{ route('panel.pengaturan.update') }}" class="grid gap-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="tab" value="layanan">
                <x-panel.field nama="registrasi_buka" label="Pendaftaran pemohon baru" hint="Bila dimatikan, halaman daftar menampilkan pesan penutupan dan pendaftaran baru ditolak.">
                    <label for="p-registrasi_buka" class="inline-flex min-h-[44px] cursor-pointer items-center gap-3">
                        <input id="p-registrasi_buka" name="registrasi_buka" type="checkbox" value="1" @checked(old('registrasi_buka', $val('registrasi.buka')) === '1') class="h-6 w-6">
                        <span class="text-base font-semibold" style="color: var(--teks);">Buka pendaftaran akun Masyarakat baru</span>
                    </label>
                </x-panel.field>
                <div><x-ui.button>Simpan layanan</x-ui.button></div>
            </form>
        </x-ui.card>
    @endif
@endsection
