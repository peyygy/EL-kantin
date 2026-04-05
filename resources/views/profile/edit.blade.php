@extends('layouts.app')

@section('title', 'Edit Profil')

@section('styles')
<style>
    .profile-form-shell {
        max-width: 640px;
    }

    .profile-errors {
        padding-left: 18px;
    }
</style>
@endsection

@section('content')
<div class="stack profile-form-shell">
    <div class="page-header">
        <div>
            <h1>Edit Profil</h1>
            <p>Perbarui data akun utama Anda.</p>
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

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            @if($user->role->name === 'siswa' && $user->nisn)
                <div class="form-group">
                    <label>NISN</label>
                    <input type="text" value="{{ $user->nisn }}" disabled>
                    <small class="text-muted">NISN tidak dapat diubah.</small>
                </div>
            @endif

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}">
                @error('phone') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="address" rows="4">{{ old('address', $user->address) }}</textarea>
                @error('address') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="flex-between">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('profile.show') }}" class="btn btn-muted">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection


