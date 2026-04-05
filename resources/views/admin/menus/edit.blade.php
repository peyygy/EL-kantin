@extends('layouts.app')

@section('title', 'Edit Menu')

@section('styles')
<style>
    .am-form-shell {
        max-width: 680px;
    }

    .am-form-head {
        margin-bottom: 28px;
    }

    .am-form-title {
        margin: 0 0 8px;
        font-size: 1.9rem;
        letter-spacing: -0.02em;
        color: #111;
    }

    .am-form-subtitle {
        margin: 0;
        color: #5b5b5b;
    }

    .am-form-card {
        background: #fff;
        border: 1px solid #d9d9d9;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
    }

    .am-form-group {
        margin-bottom: 18px;
    }

    .am-form-group:last-of-type {
        margin-bottom: 26px;
    }

    .am-form-label {
        display: block;
        margin-bottom: 8px;
        color: #1b1b1b;
        font-weight: 700;
        font-size: 0.92rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .am-form-control {
        width: 100%;
        border: 1px solid #cfcfcf;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 0.95rem;
        background: #f7f7f7;
        color: #121212;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .am-form-control:focus {
        outline: none;
        border-color: #222;
        box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
        background: #fff;
    }

    .am-form-textarea {
        min-height: 102px;
        resize: vertical;
    }

    .am-form-error {
        display: block;
        margin-top: 6px;
        color: #1f1f1f;
        font-size: 0.83rem;
    }

    .am-errors {
        margin-bottom: 20px;
    }

    .am-errors-list {
        margin: 0;
        padding-left: 20px;
    }

    .am-form-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .am-btn {
        border: 0;
        border-radius: 10px;
        text-align: center;
        text-decoration: none;
        padding: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .am-btn-primary {
        background: linear-gradient(140deg, #101010 0%, #3a3a3a 100%);
        color: #fff;
    }

    .am-btn-primary:hover {
        filter: brightness(1.08);
    }

    .am-btn-muted {
        background: #ececec;
        color: #232323;
    }

    .am-btn-muted:hover {
        background: #dedede;
    }

    @media (max-width: 700px) {
        .am-form-card {
            padding: 20px;
            border-radius: 12px;
        }

        .am-form-title {
            font-size: 1.55rem;
        }

        .am-form-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="am-form-shell">
    <div class="am-form-head">
        <h1 class="am-form-title">Edit Menu</h1>
        <p class="am-form-subtitle">Perbarui informasi menu Anda.</p>
    </div>

    <div class="am-form-card">
        @if($errors->any())
        <div class="alert alert-error am-errors">
            <ul class="am-errors-list">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.menus.update', $menu) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="am-form-group">
                <label class="am-form-label">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name', $menu->name) }}" required class="am-form-control">
                @error('name')
                <small class="am-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="am-form-group">
                <label class="am-form-label">Deskripsi</label>
                <textarea name="description" class="am-form-control am-form-textarea">{{ old('description', $menu->description) }}</textarea>
                @error('description')
                <small class="am-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="am-form-group">
                <label class="am-form-label">Kategori</label>
                <select name="category_id" required class="am-form-control">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id', $menu->category_id) === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')
                <small class="am-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="am-form-group">
                <label class="am-form-label">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $menu->price) }}" required min="0" step="100" class="am-form-control">
                @error('price')
                <small class="am-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="am-form-group">
                <label class="am-form-label">Stok</label>
                <input type="number" name="stock_available" value="{{ old('stock_available', $menu->stock_available) }}" required min="0" class="am-form-control">
                @error('stock_available')
                <small class="am-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="am-form-actions">
                <button type="submit" class="am-btn am-btn-primary">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.menus.index') }}" class="am-btn am-btn-muted">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection


