@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('styles')
<style>
    .su-form-shell {
        max-width: 680px;
    }

    .su-form-head {
        margin-bottom: 28px;
    }

    .su-form-title {
        margin: 0 0 8px;
        font-size: 1.9rem;
        letter-spacing: -0.02em;
        color: #111;
    }

    .su-form-subtitle {
        margin: 0;
        color: #5b5b5b;
    }

    .su-form-card {
        background: #fff;
        border: 1px solid #d9d9d9;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
    }

    .su-form-group {
        margin-bottom: 18px;
    }

    .su-form-group:last-of-type {
        margin-bottom: 26px;
    }

    .su-form-label {
        display: block;
        margin-bottom: 8px;
        color: #1b1b1b;
        font-weight: 700;
        font-size: 0.92rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .su-form-control {
        width: 100%;
        border: 1px solid #cfcfcf;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 0.95rem;
        background: #f7f7f7;
        color: #121212;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .su-form-control:focus {
        outline: none;
        border-color: #222;
        box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
        background: #fff;
    }

    .su-form-error {
        display: block;
        margin-top: 6px;
        color: #1f1f1f;
        font-size: 0.83rem;
    }

    .su-errors {
        margin-bottom: 20px;
    }

    .su-errors-list {
        margin: 0;
        padding-left: 20px;
    }

    .su-form-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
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
        background: linear-gradient(140deg, #101010 0%, #3a3a3a 100%);
        color: #fff;
    }

    .su-btn-primary:hover {
        filter: brightness(1.08);
    }

    .su-btn-muted {
        background: #ececec;
        color: #232323;
    }

    .su-btn-muted:hover {
        background: #dedede;
    }

    @media (max-width: 700px) {
        .su-form-card {
            padding: 20px;
            border-radius: 12px;
        }

        .su-form-title {
            font-size: 1.55rem;
        }

        .su-form-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="su-form-shell">
    <div class="su-form-head">
        <h1 class="su-form-title">Edit Pengguna</h1>
        <p class="su-form-subtitle">Update informasi pengguna.</p>
    </div>

    <div class="su-form-card">
        @if($errors->any())
        <div class="alert alert-error su-errors">
            <ul class="su-errors-list">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('superadmin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="su-form-group">
                <label class="su-form-label">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="su-form-control">
                @error('name')
                <small class="su-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="su-form-group">
                <label class="su-form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="su-form-control">
                @error('email')
                <small class="su-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="su-form-group">
                <label class="su-form-label">Role</label>
                <select name="role_id" id="role_id" required class="su-form-control">
                    @foreach($roles as $role)
                    <option value="{{ $role->id }}" @if((string) old('role_id', $user->role_id) === (string) $role->id)selected@endif>{{ ucwords(str_replace('_', ' ', $role->name)) }}</option>
                    @endforeach
                </select>
                @error('role_id')
                <small class="su-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="su-form-group" id="nisn_group" style="display: none;">
                <label class="su-form-label">NISN</label>
                <input type="text" name="nisn" id="nisn" value="{{ old('nisn', $user->nisn) }}" class="su-form-control" placeholder="10 digit NISN siswa">
                @error('nisn')
                <small class="su-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="su-form-group" id="canteen_group" style="display: none;">
                <label class="su-form-label">Kantin</label>
                <select name="canteen_id" id="canteen_id" class="su-form-control">
                    <option value="">-- Pilih Kantin --</option>
                    @foreach($canteens as $canteen)
                    <option value="{{ $canteen->id }}" @if((string) old('canteen_id', $user->canteen_id) === (string) $canteen->id)selected@endif>{{ $canteen->name }}</option>
                    @endforeach
                </select>
                @error('canteen_id')
                <small class="su-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="su-form-group">
                <label class="su-form-label">Status</label>
                <select name="status" required class="su-form-control">
                    <option value="active" @if($user->status === 'active')selected@endif>Aktif</option>
                    <option value="inactive" @if($user->status === 'inactive')selected@endif>Tidak Aktif</option>
                </select>
                @error('status')
                <small class="su-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="su-form-actions">
                <button type="submit" class="su-btn su-btn-primary">
                    Simpan Perubahan
                </button>
                <a href="{{ route('superadmin.users.index') }}" class="su-btn su-btn-muted">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const roleSelect = document.getElementById('role_id');
        const nisnGroup = document.getElementById('nisn_group');
        const nisnInput = document.getElementById('nisn');
        const canteenGroup = document.getElementById('canteen_group');
        const canteenInput = document.getElementById('canteen_id');

        function getRoleName() {
            const selected = roleSelect.options[roleSelect.selectedIndex];
            return selected ? selected.text.toLowerCase().replace(/\s+/g, '_') : '';
        }

        function applyRoleFields() {
            const roleName = getRoleName();
            const isSiswa = roleName === 'siswa';
            const isAdminKantin = roleName === 'admin_kantin';

            nisnGroup.style.display = isSiswa ? 'block' : 'none';
            nisnInput.required = isSiswa;
            if (!isSiswa) {
                nisnInput.value = '';
            }

            canteenGroup.style.display = isAdminKantin ? 'block' : 'none';
            canteenInput.required = isAdminKantin;
            if (!isAdminKantin) {
                canteenInput.value = '';
            }
        }

        roleSelect.addEventListener('change', applyRoleFields);
        applyRoleFields();
    })();
</script>
@endsection


