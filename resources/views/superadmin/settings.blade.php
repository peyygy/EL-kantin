@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('styles')
<style>
    .sys-settings-shell {
        max-width: 860px;
    }

    .sys-settings-head {
        margin-bottom: 28px;
    }

    .sys-settings-title {
        margin: 0 0 8px;
        font-size: 1.95rem;
        letter-spacing: -0.02em;
        color: #111;
    }

    .sys-settings-subtitle {
        margin: 0;
        color: #5e5e5e;
    }

    .sys-settings-card {
        background: #fff;
        border: 1px solid #d6d6d6;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 18px 42px rgba(0, 0, 0, 0.08);
    }

    .sys-settings-grid {
        display: grid;
        gap: 18px;
    }

    .sys-settings-section-title {
        margin: 0 0 12px;
        color: #1c1c1c;
        font-size: 1.05rem;
    }

    .sys-settings-panel {
        padding: 16px;
        background: #f5f5f5;
        border: 1px solid #e2e2e2;
        border-radius: 10px;
    }

    .sys-settings-row {
        margin: 5px 0;
        color: #4f4f4f;
    }

    .sys-settings-actions {
        margin-top: 26px;
        padding-top: 20px;
        border-top: 1px solid #e6e6e6;
    }

    .sys-settings-button {
        display: inline-block;
        background: linear-gradient(135deg, #111 0%, #3f3f3f 100%);
        color: #fff;
        padding: 12px 30px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
    }

    .sys-settings-button:hover {
        filter: brightness(1.08);
    }

    @media (max-width: 700px) {
        .sys-settings-card {
            padding: 20px;
        }

        .sys-settings-title {
            font-size: 1.6rem;
        }

        .sys-settings-button {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
<div class="sys-settings-shell">
    <div class="sys-settings-head">
        <h1 class="sys-settings-title">Pengaturan Sistem</h1>
        <p class="sys-settings-subtitle">Kelola konfigurasi global sistem KantinKu.</p>
    </div>

    <div class="sys-settings-card">
        <div class="sys-settings-grid">
            <div>
                <h3 class="sys-settings-section-title">Informasi Sekolah</h3>
                <div class="sys-settings-panel">
                    <p class="sys-settings-row"><strong>Nama Sekolah:</strong> SMA Negeri 1 Kota</p>
                    <p class="sys-settings-row"><strong>Tahun Ajaran:</strong> 2024/2025</p>
                </div>
            </div>

            <div>
                <h3 class="sys-settings-section-title">Pengaturan Pembayaran</h3>
                <div class="sys-settings-panel">
                    <p class="sys-settings-row"><strong>Min Top Up:</strong> Rp 10.000</p>
                    <p class="sys-settings-row"><strong>Biaya Admin:</strong> Gratis</p>
                </div>
            </div>

            <div>
                <h3 class="sys-settings-section-title">Keamanan</h3>
                <div class="sys-settings-panel">
                    <p class="sys-settings-row"><strong>Verifikasi Email:</strong> Aktif</p>
                    <p class="sys-settings-row"><strong>Login Dua Faktor:</strong> Tidak Aktif</p>
                </div>
            </div>
        </div>

        <div class="sys-settings-actions">
            <a href="javascript:alert('Fitur edit pengaturan akan segera tersedia.')" class="sys-settings-button">
                Edit Pengaturan
            </a>
        </div>
    </div>
</div>
@endsection


