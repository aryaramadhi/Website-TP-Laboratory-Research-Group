@extends('errors.layout')

@section('title', '500 - Gangguan Internal Server | TP Laboratory')
@section('description', 'Terjadi gangguan internal server sementara pada situs TP Laboratory Research Group.')
@section('code', '500')
@section('heading', 'Gangguan Internal Server')
@section('message', 'Maaf, saat ini terjadi gangguan pada sistem server kami. Silakan coba beberapa saat lagi atau kembali ke Beranda.')

@section('icon')
    <div class="error-card__icon-wrap error-card__icon-wrap--server" aria-hidden="true">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
            <line x1="12" y1="9" x2="12" y2="13"></line>
            <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
    </div>
@endsection
