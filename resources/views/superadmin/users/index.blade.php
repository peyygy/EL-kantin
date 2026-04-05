@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('styles')
<style>
    .sa-inline-form {
        display: inline;
    }

    .sa-pagination {
        margin-top: 14px;
    }

    .sa-action-menu {
        position: relative;
        display: inline-block;
    }

    .sa-action-trigger {
        border: 1px solid #d6d6d6;
        background: #fff;
        color: #111;
        border-radius: 10px;
        min-width: 42px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        font-weight: 700;
    }

    .sa-action-trigger:hover {
        background: #f6f6f6;
    }

    .sa-action-menu[open] .sa-action-trigger {
        background: #efefef;
        border-color: #c8c8c8;
    }

    .sa-action-dropdown {
        position: absolute;
        right: 0;
        top: calc(100% + 8px);
        min-width: 150px;
        background: #fff;
        border: 1px solid #dddddd;
        border-radius: 10px;
        box-shadow: 0 14px 24px rgba(0, 0, 0, 0.12);
        padding: 6px;
        z-index: 20;
    }

    .sa-action-item,
    .sa-action-submit {
        width: 100%;
        display: block;
        text-align: left;
        border: none;
        background: transparent;
        color: #202020;
        text-decoration: none;
        padding: 9px 10px;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
    }

    .sa-action-item:hover,
    .sa-action-submit:hover {
        background: #f5f5f5;
    }

    .sa-action-submit.sa-danger {
        color: #a01515;
    }
</style>
@endsection

@section('content')
<div class="stack">
    <div class="page-header">
        <div>
            <h1>Kelola Pengguna</h1>
            <p>Atur akun, peran, dan status pengguna sistem.</p>
        </div>
        <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary">Tambah Pengguna</a>
    </div>

    <div class="card">
        @if($users->count() > 0)
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ ucwords(str_replace('_', ' ', $user->role?->name ?? '-')) }}</td>
                                <td>
                                    <span class="badge {{ $user->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                                <td>
                                    <details class="sa-action-menu">
                                        <summary class="sa-action-trigger" aria-label="Aksi">&hellip;</summary>
                                        <div class="sa-action-dropdown">
                                            <a href="{{ route('superadmin.users.show', $user) }}" class="sa-action-item">Detail</a>
                                            <a href="{{ route('superadmin.users.edit', $user) }}" class="sa-action-item">Edit</a>
                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('superadmin.users.destroy', $user) }}" method="POST" class="sa-inline-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="sa-action-submit sa-danger" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="sa-pagination">{{ $users->links() }}</div>
            @endif
        @else
            <p class="text-muted">Belum ada pengguna. Silakan tambahkan pengguna baru.</p>
        @endif
    </div>
</div>
@endsection


