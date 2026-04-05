@extends('layouts.app')

@section('title', 'Detail Kantin')

@section('styles')
<style>
    .sc-detail-shell {
        max-width: 760px;
    }

    .sc-detail-head {
        margin-bottom: 28px;
    }

    .sc-detail-title {
        margin: 0 0 8px;
        color: #121212;
        font-size: 1.9rem;
        letter-spacing: -0.02em;
    }

    .sc-detail-subtitle {
        margin: 0;
        color: #5d5d5d;
    }

    .sc-detail-card {
        background: #fff;
        border: 1px solid #d7d7d7;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
        margin-bottom: 18px;
    }

    .sc-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .sc-detail-full {
        grid-column: 1 / -1;
    }

    .sc-detail-label {
        margin: 0 0 6px;
        color: #767676;
        font-size: 0.76rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-weight: 700;
    }

    .sc-detail-value {
        margin: 0;
        color: #1a1a1a;
        font-weight: 600;
    }

    .sc-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        background: #ececec;
        color: #232323;
    }

    .sc-actions {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .sc-btn {
        border: 0;
        border-radius: 10px;
        text-align: center;
        text-decoration: none;
        padding: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .sc-btn-primary {
        background: linear-gradient(140deg, #111 0%, #3e3e3e 100%);
        color: #fff;
    }

    .sc-btn-danger {
        width: 100%;
        background: #262626;
        color: #fff;
    }

    .sc-btn-muted {
        background: #ececec;
        color: #222;
    }

    .sc-btn-primary:hover,
    .sc-btn-danger:hover {
        filter: brightness(1.08);
    }

    .sc-btn-muted:hover {
        background: #dcdcdc;
    }

    @media (max-width: 760px) {
        .sc-detail-grid,
        .sc-actions {
            grid-template-columns: 1fr;
        }

        .sc-detail-card {
            padding: 20px;
            border-radius: 12px;
        }

        .sc-detail-title {
            font-size: 1.55rem;
        }
    }
</style>
@endsection

@section('content')
<div class="sc-detail-shell">
    <div class="sc-detail-head">
        <h1 class="sc-detail-title">Detail Kantin</h1>
        <p class="sc-detail-subtitle">{{ $canteen->name }}</p>
    </div>

    <div class="sc-detail-card">
        <div class="sc-detail-grid">
            <div>
                <p class="sc-detail-label">Nama Kantin</p>
                <p class="sc-detail-value">{{ $canteen->name }}</p>
            </div>

            <div class="sc-detail-full">
                <p class="sc-detail-label">Lokasi</p>
                <p class="sc-detail-value">{{ $canteen->address }}</p>
            </div>

            <div>
                <p class="sc-detail-label">Nomor Telepon</p>
                <p class="sc-detail-value">{{ $canteen->phone ?? '-' }}</p>
            </div>

            <div>
                <p class="sc-detail-label">Status</p>
                <div>
                    @if($canteen->status === 'active')
                    <span class="sc-status">Aktif</span>
                    @else
                    <span class="sc-status">Tidak Aktif</span>
                    @endif
                </div>
            </div>

            <div>
                <p class="sc-detail-label">Jumlah Menu</p>
                <p class="sc-detail-value">{{ $canteen->menus->count() }}</p>
            </div>

            <div>
                <p class="sc-detail-label">Dari Sistem</p>
                <p class="sc-detail-value">{{ $canteen->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>

    <div class="sc-actions">
        <a href="{{ route('superadmin.canteens.edit', $canteen) }}" class="sc-btn sc-btn-primary">
            Edit
        </a>
        <form action="{{ route('superadmin.canteens.destroy', $canteen) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus kantin ini?')" class="sc-btn sc-btn-danger">
                Hapus
            </button>
        </form>
        <a href="{{ route('superadmin.canteens.index') }}" class="sc-btn sc-btn-muted">
            Kembali
        </a>
    </div>
</div>
@endsection


