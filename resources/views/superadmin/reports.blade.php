@extends('layouts.app')

@section('title', 'Laporan Sistem')

@section('styles')
<style>
    .sys-report-shell {
        max-width: 1000px;
    }

    .sys-report-head {
        margin-bottom: 28px;
    }

    .sys-report-title {
        margin: 0 0 8px;
        color: #111;
        font-size: 1.95rem;
        letter-spacing: -0.02em;
    }

    .sys-report-subtitle {
        margin: 0;
        color: #5d5d5d;
    }

    .sys-report-card {
        background: #fff;
        border: 1px solid #d7d7d7;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
    }

    .sys-report-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .sys-report-stat {
        background: #f5f5f5;
        padding: 18px;
        border-radius: 10px;
        border-left: 4px solid #151515;
    }

    .sys-report-label {
        margin: 0;
        color: #5e5e5e;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 700;
    }

    .sys-report-value {
        margin: 10px 0 0;
        color: #191919;
        font-size: 1.6rem;
        font-weight: 700;
    }

    .sys-report-empty {
        margin: 0;
        color: #666;
        text-align: center;
        padding: 34px 16px;
    }

    @media (max-width: 700px) {
        .sys-report-card {
            padding: 20px;
            border-radius: 12px;
        }

        .sys-report-title {
            font-size: 1.6rem;
        }

        .sys-report-value {
            font-size: 1.35rem;
        }
    }
</style>
@endsection

@section('content')
<div class="sys-report-shell">
    <div class="sys-report-head">
        <h1 class="sys-report-title">Laporan Sistem</h1>
        <p class="sys-report-subtitle">Lihat laporan penjualan global dari semua kantin.</p>
    </div>

    <div class="sys-report-card">
        <div class="sys-report-stats">
            <div class="sys-report-stat">
                <p class="sys-report-label">Total Pesanan</p>
                <p class="sys-report-value">0</p>
            </div>
            <div class="sys-report-stat">
                <p class="sys-report-label">Total Pendapatan</p>
                <p class="sys-report-value">Rp 0</p>
            </div>
            <div class="sys-report-stat">
                <p class="sys-report-label">Rata-rata Pesanan</p>
                <p class="sys-report-value">Rp 0</p>
            </div>
        </div>

        <p class="sys-report-empty">Laporan sistem akan ditampilkan di sini.</p>
    </div>
</div>
@endsection


