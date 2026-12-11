{{-- Isi demo panel: dipakai dua kali (terang + gelap) di design/panel. --}}
@php
    $baris = [
        ['nomor' => 'BS-2026-PKH-00001', 'nama' => 'Marta Lodok', 'program' => 'PKH', 'status' => 'diajukan', 'tanggal' => '12 Jan 2026'],
        ['nomor' => 'BS-2026-BPNT-00002', 'nama' => 'Yohanis Malo', 'program' => 'BPNT', 'status' => 'perlu_perbaikan', 'tanggal' => '13 Jan 2026'],
        ['nomor' => 'BS-2026-PKH-00003', 'nama' => 'Maria Deta', 'program' => 'PKH', 'status' => 'dalam_verifikasi', 'tanggal' => '14 Jan 2026'],
        ['nomor' => 'BS-2026-BLT-00004', 'nama' => 'Petrus Kaka', 'program' => 'BLT Dana Desa', 'status' => 'disetujui', 'tanggal' => '15 Jan 2026'],
        ['nomor' => 'BS-2026-BPNT-00005', 'nama' => 'Anna Wara', 'program' => 'BPNT', 'status' => 'ditolak', 'tanggal' => '16 Jan 2026'],
    ];
@endphp

<div class="grid gap-4 sm:grid-cols-3">
    <x-panel.stat label="Perlu ditindak" nilai="12" catatan="Termasuk 3 melewati SLA 7 hari" />
    <x-panel.stat label="Dalam verifikasi" nilai="8" catatan="Diperbarui hari ini" />
    <x-panel.stat label="Disetujui bulan ini" nilai="46" catatan="Naik 6 dari bulan lalu" />
</div>

<div class="mt-6">
    <x-panel.tabs :items="[
        ['label' => 'Semua (66)', 'href' => '#', 'aktif' => true],
        ['label' => 'Diajukan (12)', 'href' => '#'],
        ['label' => 'Perlu Perbaikan (5)', 'href' => '#'],
    ]" />
</div>

<x-panel.toolbar aksi="#" placari="Cari nomor atau nama…">
    <div>
        <label for="flt-status-{{ $mode }}" class="mb-1 block text-sm font-semibold" style="color: var(--teks);">Status</label>
        <select id="flt-status-{{ $mode }}" name="status" class="select-panel min-h-[44px] rounded border-2 bg-white px-3 py-2 text-base" style="border-color: var(--garis); color: var(--arang); border-radius: var(--radius);">
            <option value="">Semua</option>
            <option value="diajukan">Diajukan</option>
            <option value="dalam_verifikasi">Dalam Verifikasi</option>
        </select>
    </div>
</x-panel.toolbar>

<x-panel.tabel :kolom="6">
    <x-slot:kepala>
        <x-panel.th-sort kolom="nomor" label="Nomor" />
        <x-panel.th-sort kolom="nama" label="Nama" class="min-w-[10rem]" />
        <th scope="col" class="px-4 py-3">Program</th>
        <th scope="col" class="px-4 py-3">Status</th>
        <x-panel.th-sort kolom="created_at" label="Tanggal" />
        <th scope="col" class="px-4 py-3"><span class="sr-only">Aksi</span></th>
    </x-slot:kepala>
    <x-slot:badan>
        @foreach ($baris as $b)
            <tr>
                <td data-label="Nomor" class="px-4 py-3 font-semibold whitespace-nowrap">{{ $b['nomor'] }}</td>
                <td data-label="Nama" class="px-4 py-3 min-w-[10rem]">{{ $b['nama'] }}</td>
                <td data-label="Program" class="px-4 py-3">{{ $b['program'] }}</td>
                <td data-label="Status" class="px-4 py-3"><x-ui.badge-status :status="$b['status']" /></td>
                <td data-label="Tanggal" class="px-4 py-3 whitespace-nowrap">{{ $b['tanggal'] }}</td>
                <td data-label="Aksi" class="px-4 py-3">
                    <x-panel.dropdown label="Aksi">
                        <a href="#" role="menuitem" class="flex min-h-[44px] items-center px-4 text-[15px]" style="color: var(--teks);">Detail</a>
                        <a href="#" role="menuitem" class="flex min-h-[44px] items-center px-4 text-[15px]" style="color: var(--teks);">Verifikasi</a>
                    </x-panel.dropdown>
                </td>
            </tr>
        @endforeach
    </x-slot:badan>
    <x-slot:kaki>
        <nav aria-label="Paginasi contoh" class="flex flex-wrap items-center gap-1 text-sm">
            <span class="px-2" style="color: var(--teks);">Halaman 1 dari 7</span>
            <a href="#" aria-current="page" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded font-bold text-white" style="background-color: var(--mengkudu);">1</a>
            <a href="#" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded border" style="border-color: var(--garis); color: var(--teks);">2</a>
            <a href="#" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded border" style="border-color: var(--garis); color: var(--teks);">3</a>
            <a href="#" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded border" style="border-color: var(--garis); color: var(--teks);">Berikutnya</a>
        </nav>
    </x-slot:kaki>
</x-panel.tabel>

<div class="mt-6 grid gap-4 md:grid-cols-2">
    <div class="rounded border p-5" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
        <h3 class="font-judul text-lg font-semibold" style="color: var(--judul);">Contoh field form</h3>
        <div class="mt-3 space-y-4">
            <x-panel.field nama="nama_program_{{ $mode }}" label="Nama program" :wajib="true" hint="Nama resmi sesuai SK Dinas.">
                <input id="p-nama_program_{{ $mode }}" name="nama_program_{{ $mode }}" type="text" class="min-h-[44px] w-full rounded border-2 bg-white px-3 py-2 text-base" style="border-color: var(--garis); color: var(--arang); border-radius: var(--radius);">
            </x-panel.field>
        </div>
    </div>
    <div class="rounded border p-5" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
        <h3 class="font-judul text-lg font-semibold" style="color: var(--judul);">Contoh modal konfirmasi</h3>
        <p class="mt-1 text-sm" style="color: var(--teks);">Tombol di bawah membuka dialog hapus (Alpine + teleport).</p>
        <div class="mt-3">
            <x-panel.modal judul="Hapus data contoh?" deskripsi="Data yang dihapus masuk arsip dan tidak tampil di tabel. Tindakan ini dicatat di log aktivitas." aksi="#" teksTombol="Ya, hapus">
                <x-slot:pemicu>
                    <button type="button" class="inline-flex min-h-[44px] items-center rounded px-5 py-2 text-base font-semibold text-white" style="background-color: var(--mengkudu); border-radius: var(--radius);">Hapus contoh</button>
                </x-slot:pemicu>
            </x-panel.modal>
        </div>
    </div>
</div>
