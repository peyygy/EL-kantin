@extends('layouts.app')

@section('title', 'Pengaturan')

@section('styles')
<style>
    .profile-form-shell {
        max-width: 640px;
    }

    .profile-errors {
        padding-left: 18px;
    }

    .profile-tip-card {
        background: #f2f2f2;
        border-color: #d6d6d6;
    }

    .profile-tip-text {
        color: #262626;
    }
</style>
@endsection

@section('content')
<div class="stack profile-form-shell">
    <div class="page-header">
        <div>
            <h1>Pengaturan Keamanan</h1>
            <p>Ubah password akun untuk menjaga keamanan akses.</p>
        </div>
    </div>

    <div class="card">
        @if($errors->any())
            <div class="alert alert-error">
                <ul class="profile-errors">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update-settings') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Password Saat Ini</label>
                <input type="password" name="current_password" required>
                @error('current_password') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password" required>
                @error('password') <span class="error-text">{{ $message }}</span> @enderror
                <small class="text-muted">Gunakan minimal 6 karakter dan kombinasikan huruf + angka.</small>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <div class="flex-between">
                <button type="submit" class="btn btn-primary">Simpan Password</button>
                <a href="{{ route('profile.show') }}" class="btn btn-muted">Kembali</a>
            </div>
        </form>
    </div>

    <div class="card profile-tip-card">
        <p class="text-muted profile-tip-text">
            Tips: jangan gunakan tanggal lahir atau nama sebagai password, dan ganti secara berkala.
        </p>
    </div>
</div>
@endsection


