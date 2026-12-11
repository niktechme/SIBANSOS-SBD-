<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Ambang SLA antrean verifikasi (hari kalender)
    |--------------------------------------------------------------------------
    |
    | peringatan: tampil "Menunggu N hari" (token emas + ikon jam).
    | terlambat: penanda "Terlambat" (token tolak + ikon seru).
    |
    */

    'sla_peringatan_hari' => (int) env('SLA_PERINGATAN_HARI', 3),
    'sla_terlambat_hari' => (int) env('SLA_TERLAMBAT_HARI', 7),

];
