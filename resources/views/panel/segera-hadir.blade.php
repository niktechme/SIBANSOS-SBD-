{{-- Placeholder modul yang fasenya belum dikerjakan. --}}
@extends('layouts.panel')

@section('title', $judul)
@section('menu-aktif', $menu)
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => $judul]]" />
@endsection

@section('konten')
    <x-panel.empty
        judul="{{ $judul }} segera hadir"
        deskripsi="Modul ini dibangun pada {{ $fase }}. Data dasar (pengajuan, penerima, program) sudah siap dan tidak berubah."
    />
@endsection
