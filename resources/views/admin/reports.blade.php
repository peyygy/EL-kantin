@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('styles')
<style>
    .report-shell {
        max-width: 1000px;
    }

    .report-head {
        margin-bottom: 28px;
    }

    .report-title {
        margin: 0 0 8px;
        color: #111;
        font-size: 1.95rem;
        letter-spacing: -0.02em;
    }

    .report-subtitle {
        margin: 0;
        color: #5d5d5d;
    }

    .report-card {
        background: #fff;
        border: 1px solid #d7d7d7;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
    }

    .report-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .report-stat {
        background: #f5f5f5;
        padding: 18px;
        border-radius: 10px;
        border-left: 4px solid #151515;
    }

    .report-label {
        margin: 0;
        color: #5e5e5e;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 700;
    }

    .report-value {
        margin: 10px 0 0;
        color: #191919;
        font-size: 1.6rem;
        font-weight: 700;
    }

    .report-empty {
        margin: 0;
        color: #666;
        text-align: center;
        padding: 34px 16px;
    }

    @media (max-width: 700px) {
        .report-card {
            padding: 20px;
            border-radius: 12px;
        }

        .report-title {
            font-size: 1.6rem;
        }

        .report-value {
            font-size: 1.35rem;
        }
    }
</style>
@endsection

@section('content')
<div class="report-shell">
    <div class="report-head">
        <h1 class="report-title">Laporan Penjualan</h1>
        <p class="report-subtitle">Lihat laporan penjualan menu kantin Anda.</p>
    </div>

    <div class="report-card">
        <div class="report-stats">
            <div class="report-stat">
                <p class="report-label">Total Pesanan</p>
                <p class="report-value">0</p>
            </div>
            <div class="report-stat">
                <p class="report-label">Total Pendapatan</p>
                <p class="report-value">Rp 0</p>
            </div>
            <div class="report-stat">
                <p class="report-label">Rata-rata Pesanan</p>
                <p class="report-value">Rp 0</p>
            </div>
        </div>

        <p class="report-empty">Laporan penjualan akan ditampilkan di sini.</p>
    </div>
</div>
@endsection


