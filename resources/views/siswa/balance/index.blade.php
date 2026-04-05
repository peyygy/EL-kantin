@extends('layouts.app')

@section('title', 'Aktivasi E-Wallet')

@section('styles')
<style>
    .balance-shell {
        max-width: 920px;
    }

    .balance-title-row {
        margin-bottom: 10px;
    }

    .balance-muted-top {
        margin-top: 12px;
    }

    .balance-list {
        padding-left: 18px;
        color: var(--text);
        line-height: 1.75;
    }

    .balance-help-title {
        margin-bottom: 12px;
    }

    .balance-help-text {
        margin-bottom: 14px;
    }
</style>
@endsection

@section('content')
<div class="stack balance-shell">
    <div class="page-header">
        <h1>Aktivasi E-Wallet</h1>
        <p>Pembayaran untuk akun siswa menggunakan aplikasi e-wallet pihak ketiga. Fitur top up saldo internal sudah dinonaktifkan.</p>
    </div>

    <div class="card">
        <h3 class="balance-title-row">Status Pembayaran</h3>
        <span class="badge badge-info">Gunakan E-Wallet Pihak Ketiga</span>
        <p class="text-muted balance-muted-top">
            Saat checkout, lakukan pembayaran langsung dari aplikasi e-wallet Anda. Sistem tidak lagi menggunakan saldo dompet internal.
        </p>
    </div>

    <div class="card">
        <h3 class="balance-help-title">Langkah Aktivasi</h3>
        <ol class="balance-list">
            <li>Pastikan aplikasi e-wallet Anda aktif dan terverifikasi.</li>
            <li>Hubungkan metode pembayaran e-wallet saat proses checkout.</li>
            <li>Konfirmasi pembayaran di aplikasi e-wallet ketika diminta.</li>
            <li>Simpan bukti transaksi untuk kebutuhan verifikasi jika diperlukan.</li>
        </ol>
    </div>

    <div class="card">
        <h3 class="balance-help-title">Butuh Bantuan?</h3>
        <p class="text-muted balance-help-text">
            Jika aktivasi e-wallet Anda bermasalah, hubungi petugas atau admin kantin untuk panduan lanjutan.
        </p>
        <a href="{{ route('siswa.menus') }}" class="btn btn-primary">Kembali ke Menu</a>
    </div>
</div>
@endsection


