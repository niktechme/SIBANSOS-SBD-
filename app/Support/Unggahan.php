<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * Menerjemahkan kode galat unggah PHP menjadi pesan Indonesia.
 *
 * Aturan `file` Laravel hanya melaporkan `validation.uploaded` tanpa sebab;
 * helper ini dipakai di withValidator agar pengguna tahu apa yang terjadi
 * (termasuk kode galat untuk dilaporkan ke petugas).
 */
class Unggahan
{
    /**
     * Pesan ramah bila berkas ada tetapi gagal di server, null bila tidak ada masalah.
     */
    public static function pesan(?UploadedFile $file, string $label): ?string
    {
        if ($file === null || $file->getError() === UPLOAD_ERR_OK) {
            return null;
        }

        $kode = $file->getError();

        $sebab = match ($kode) {
            UPLOAD_ERR_INI_SIZE => 'ukurannya melebihi batas server (upload_max_filesize)',
            UPLOAD_ERR_FORM_SIZE => 'ukurannya melebihi batas formulir',
            UPLOAD_ERR_PARTIAL => 'baru terunggah sebagian, kemungkinan koneksi terputus',
            UPLOAD_ERR_NO_TMP_DIR => 'server tidak punya folder penampung sementara',
            UPLOAD_ERR_CANT_WRITE => 'server gagal menulis berkas ke penyimpanan',
            UPLOAD_ERR_EXTENSION => 'dihentikan oleh ekstensi server',
            default => 'gagal diproses server',
        };

        return $label.' gagal diunggah karena '.$sebab.'. Coba lagi; bila tetap gagal, hubungi petugas (kode galat '.$kode.').';
    }
}
