@extends('errors.layout')

@section('title', '404 - Halaman Tidak Ditemukan | TP Laboratory')
@section('description', 'Halaman yang Anda tuju tidak ditemukan di situs TP Laboratory Research Group.')
@section('code', '404')
@section('heading', 'Halaman Tidak Ditemukan')
@section('message', 'Maaf, halaman yang Anda akses tidak tersedia, telah dipindahkan, atau alamat URL yang dimasukkan tidak tepat.')

@section('icon')
    <div class="error-card__icon-wrap" aria-hidden="true">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            <line x1="8" y1="11" x2="14" y2="11"></line>
        </svg>
    </div>
@endsection
