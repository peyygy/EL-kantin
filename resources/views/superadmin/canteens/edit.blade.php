@extends('layouts.app')

@section('title', 'Edit Kantin')

@section('styles')
<style>
    .sa-form-shell {
        max-width: 680px;
    }

    .sa-form-head {
        margin-bottom: 28px;
    }

    .sa-form-title {
        margin: 0 0 8px;
        font-size: 1.9rem;
        letter-spacing: -0.02em;
        color: #111;
    }

    .sa-form-subtitle {
        margin: 0;
        color: #5b5b5b;
    }

    .sa-form-card {
        background: #fff;
        border: 1px solid #d9d9d9;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
    }

    .sa-form-group {
        margin-bottom: 18px;
    }

    .sa-form-group:last-of-type {
        margin-bottom: 26px;
    }

    .sa-form-label {
        display: block;
        margin-bottom: 8px;
        color: #1b1b1b;
        font-weight: 700;
        font-size: 0.92rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .sa-form-control {
        width: 100%;
        border: 1px solid #cfcfcf;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 0.95rem;
        background: #f7f7f7;
        color: #121212;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .sa-form-control:focus {
        outline: none;
        border-color: #222;
        box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
        background: #fff;
    }

    .sa-form-textarea {
        min-height: 92px;
        resize: vertical;
    }

    .sa-form-error {
        display: block;
        margin-top: 6px;
        color: #1f1f1f;
        font-size: 0.83rem;
    }

    .sa-errors {
        margin-bottom: 20px;
    }

    .sa-errors-list {
        margin: 0;
        padding-left: 20px;
    }

    .sa-form-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .sa-btn {
        border: 0;
        border-radius: 10px;
        text-align: center;
        text-decoration: none;
        padding: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .sa-btn-primary {
        background: linear-gradient(140deg, #101010 0%, #3a3a3a 100%);
        color: #fff;
    }

    .sa-btn-primary:hover {
        filter: brightness(1.08);
    }

    .sa-btn-muted {
        background: #ececec;
        color: #232323;
    }

    .sa-btn-muted:hover {
        background: #dedede;
    }

    @media (max-width: 700px) {
        .sa-form-card {
            padding: 20px;
            border-radius: 12px;
        }

        .sa-form-title {
            font-size: 1.55rem;
        }

        .sa-form-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="sa-form-shell">
    <div class="sa-form-head">
        <h1 class="sa-form-title">Edit Kantin</h1>
        <p class="sa-form-subtitle">Update informasi kantin.</p>
    </div>

    <div class="sa-form-card">
        @if($errors->any())
        <div class="alert alert-error sa-errors">
            <ul class="sa-errors-list">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('superadmin.canteens.update', $canteen) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="sa-form-group">
                <label class="sa-form-label">Nama Kantin</label>
                <input type="text" name="name" value="{{ old('name', $canteen->name) }}" required class="sa-form-control">
                @error('name')
                <small class="sa-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="sa-form-group">
                <label class="sa-form-label">Lokasi</label>
                <textarea name="address" required class="sa-form-control sa-form-textarea">{{ old('address', $canteen->address) }}</textarea>
                @error('address')
                <small class="sa-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="sa-form-group">
                <label class="sa-form-label">Nomor Telepon</label>
                <input type="tel" name="phone" value="{{ old('phone', $canteen->phone) }}" class="sa-form-control">
                @error('phone')
                <small class="sa-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="sa-form-group">
                <label class="sa-form-label">Status</label>
                <select name="status" required class="sa-form-control">
                    <option value="active" @if($canteen->status === 'active')selected@endif>Aktif</option>
                    <option value="inactive" @if($canteen->status === 'inactive')selected@endif>Tidak Aktif</option>
                </select>
                @error('status')
                <small class="sa-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="sa-form-actions">
                <button type="submit" class="sa-btn sa-btn-primary">
                    Simpan Perubahan
                </button>
                <a href="{{ route('superadmin.canteens.index') }}" class="sa-btn sa-btn-muted">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection


