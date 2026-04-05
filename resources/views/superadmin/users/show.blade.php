@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('styles')
<style>
    .su-detail-shell {
        max-width: 760px;
    }

    .su-detail-head {
        margin-bottom: 28px;
    }

    .su-detail-title {
        margin: 0 0 8px;
        color: #121212;
        font-size: 1.9rem;
        letter-spacing: -0.02em;
    }

    .su-detail-subtitle {
        margin: 0;
        color: #5d5d5d;
    }

    .su-detail-card {
        background: #fff;
        border: 1px solid #d7d7d7;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
        margin-bottom: 18px;
    }

    .su-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .su-detail-full {
        grid-column: 1 / -1;
    }

    .su-detail-label {
        margin: 0 0 6px;
        color: #767676;
        font-size: 0.76rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-weight: 700;
    }

    .su-detail-value {
        margin: 0;
        color: #1a1a1a;
        font-weight: 600;
    }

    .su-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        background: #ececec;
        color: #232323;
    }

    .su-actions {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .su-btn {
        border: 0;
        border-radius: 10px;
        text-align: center;
        text-decoration: none;
        padding: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .su-btn-primary {
        background: linear-gradient(140deg, #111 0%, #3e3e3e 100%);
        color: #fff;
    }

    .su-btn-danger {
        width: 100%;
        background: #262626;
        color: #fff;
    }

    .su-btn-muted {
        background: #ececec;
        color: #222;
    }

    .su-btn-primary:hover,
    .su-btn-danger:hover {
        filter: brightness(1.08);
    }

    .su-btn-muted:hover {
        background: #dcdcdc;
    }

    @media (max-width: 760px) {
        .su-detail-grid,
        .su-actions {
            grid-template-columns: 1fr;
        }

        .su-detail-card {
            padding: 20px;
            border-radius: 12px;
        }

        .su-detail-title {
            font-size: 1.55rem;
        }
    }
</style>
@endsection

@section('content')
<div class="su-detail-shell">
    <div class="su-detail-head">
        <h1 class="su-detail-title">Detail Pengguna</h1>
        <p class="su-detail-subtitle">{{ $user->name }}</p>
    </div>

    <div class="su-detail-card">
        <div class="su-detail-grid">
            <div>
                <p class="su-detail-label">Nama</p>
                <p class="su-detail-value">{{ $user->name }}</p>
            </div>

            <div>
                <p class="su-detail-label">Email</p>
                <p class="su-detail-value">{{ $user->email }}</p>
            </div>

            <div>
                <p class="su-detail-label">Role</p>
                <p class="su-detail-value">{{ ucwords(str_replace('_', ' ', $user->role->name)) }}</p>
            </div>

            <div>
                <p class="su-detail-label">Status</p>
                <div>
                    @if($user->status === 'active')
                    <span class="su-status">Aktif</span>
                    @else
                    <span class="su-status">Tidak Aktif</span>
                    @endif
                </div>
            </div>

            <div>
                <p class="su-detail-label">Terdaftar Sejak</p>
                <p class="su-detail-value">{{ $user->created_at->format('d M Y H:i') }}</p>
            </div>

            @if($user->role?->name === 'siswa')
            <div>
                <p class="su-detail-label">NISN</p>
                <p class="su-detail-value">{{ $user->nisn ?? '-' }}</p>
            </div>
            @endif

            @if($user->canteen)
            <div class="su-detail-full">
                <p class="su-detail-label">Kantin</p>
                <p class="su-detail-value">{{ $user->canteen->name }}</p>
            </div>
            @endif
        </div>
    </div>

    <div class="su-actions">
        <a href="{{ route('superadmin.users.edit', $user) }}" class="su-btn su-btn-primary">
            Edit
        </a>
        <form action="{{ route('superadmin.users.destroy', $user) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')" class="su-btn su-btn-danger">
                Hapus
            </button>
        </form>
        <a href="{{ route('superadmin.users.index') }}" class="su-btn su-btn-muted">
            Kembali
        </a>
    </div>
</div>
@endsection


