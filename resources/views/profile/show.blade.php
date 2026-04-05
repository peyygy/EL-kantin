@extends('layouts.app')

@section('title', 'Profil Saya')

@section('styles')
<style>
    .profile-shell {
        max-width: 820px;
    }

    .profile-head-row {
        margin-bottom: 14px;
    }

    .profile-stats {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        margin-bottom: 0;
    }

    .profile-actions {
        margin-top: 18px;
    }
</style>
@endsection

@section('content')
<div class="stack profile-shell">
    <div class="page-header">
        <div>
            <h1>Profil Saya</h1>
            <p>Lihat data akun dan pengaturan keamanan Anda.</p>
        </div>
    </div>

    <div class="card">
        <div class="flex-between profile-head-row">
            <div>
                <h2>{{ auth()->user()->name }}</h2>
                <p class="text-muted">{{ ucwords(str_replace('_', ' ', auth()->user()->role->name)) }}</p>
            </div>
            <span class="badge badge-info">{{ auth()->user()->status ?? 'active' }}</span>
        </div>

        <div class="stats-grid profile-stats">
            <div class="stat-card">
                <p class="stat-label">Email</p>
                <p>{{ auth()->user()->email }}</p>
            </div>

            @if(auth()->user()->role->name === 'siswa' && auth()->user()->nisn)
            <div class="stat-card">
                <p class="stat-label">NISN</p>
                <p>{{ auth()->user()->nisn }}</p>
            </div>
            @endif

            <div class="stat-card">
                <p class="stat-label">Nomor Telepon</p>
                <p>{{ auth()->user()->phone ?: '-' }}</p>
            </div>

            <div class="stat-card">
                <p class="stat-label">Alamat</p>
                <p>{{ auth()->user()->address ?: '-' }}</p>
            </div>

            <div class="stat-card">
                <p class="stat-label">Bergabung Sejak</p>
                <p>{{ auth()->user()->created_at->format('d F Y') }}</p>
            </div>

            <div class="stat-card">
                <p class="stat-label">Login Terakhir</p>
                <p>{{ auth()->user()->last_login ? auth()->user()->last_login->format('d F Y H:i') : '-' }}</p>
            </div>
        </div>

        <div class="flex-between profile-actions">
            <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profil</a>
            <a href="{{ route('profile.settings') }}" class="btn btn-muted">Pengaturan Keamanan</a>
        </div>
    </div>
</div>
@endsection


