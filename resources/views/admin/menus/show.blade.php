@extends('layouts.app')

@section('title', 'Detail Menu')

@section('styles')
<style>
    .menu-show-shell {
        max-width: 760px;
    }

    .menu-show-head {
        margin-bottom: 24px;
    }

    .menu-show-title {
        margin: 0 0 8px;
        font-size: 1.9rem;
        letter-spacing: -0.02em;
        color: #111;
    }

    .menu-show-subtitle {
        margin: 0;
        color: #5b5b5b;
    }

    .menu-show-card {
        background: #fff;
        border: 1px solid #d9d9d9;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
    }

    .menu-show-grid {
        display: grid;
        grid-template-columns: 180px 1fr;
        gap: 10px 14px;
        margin: 0;
    }

    .menu-show-grid dt {
        color: #555;
        font-weight: 700;
    }

    .menu-show-grid dd {
        margin: 0;
        color: #121212;
    }

    .menu-show-actions {
        margin-top: 22px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .menu-show-btn {
        border: 0;
        border-radius: 10px;
        text-decoration: none;
        padding: 10px 14px;
        font-weight: 700;
        cursor: pointer;
        display: inline-block;
    }

    .menu-show-btn-primary {
        background: linear-gradient(140deg, #101010 0%, #3a3a3a 100%);
        color: #fff;
    }

    .menu-show-btn-muted {
        background: #ececec;
        color: #232323;
    }

    .menu-show-btn-danger {
        background: #f1f1f1;
        color: #1f1f1f;
    }

    .menu-show-delete-form {
        display: inline;
    }

    @media (max-width: 700px) {
        .menu-show-grid {
            grid-template-columns: 1fr;
            gap: 4px;
        }
    }
</style>
@endsection

@section('content')
<div class="menu-show-shell">
    <div class="menu-show-head">
        <h1 class="menu-show-title">Detail Menu</h1>
        <p class="menu-show-subtitle">Informasi lengkap menu kantin Anda.</p>
    </div>

    <div class="menu-show-card">
        <dl class="menu-show-grid">
            <dt>Nama</dt>
            <dd>{{ $menu->name }}</dd>

            <dt>Kategori</dt>
            <dd>{{ $menu->category?->name ?? '-' }}</dd>

            <dt>Harga</dt>
            <dd>Rp {{ number_format($menu->price, 0, ',', '.') }}</dd>

            <dt>Stok</dt>
            <dd>{{ $menu->stock_available }}</dd>

            <dt>Status</dt>
            <dd>{{ ucfirst($menu->status) }}</dd>

            <dt>Deskripsi</dt>
            <dd>{{ $menu->description ?: '-' }}</dd>
        </dl>

        <div class="menu-show-actions">
            <a href="{{ route('admin.menus.edit', $menu) }}" class="menu-show-btn menu-show-btn-primary">Edit</a>
            <a href="{{ route('admin.menus.index') }}" class="menu-show-btn menu-show-btn-muted">Kembali</a>

            <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="menu-show-delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="menu-show-btn menu-show-btn-danger" onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
