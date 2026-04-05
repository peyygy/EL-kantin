@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('styles')
<style>
    .admin-menus-shell { max-width: 1200px; }
    .admin-menus-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .admin-menus-head h1 {
        color: #181818;
        margin-bottom: 8px;
        font-size: 32px;
        letter-spacing: -0.01em;
    }

    .admin-menus-head p { color: #666; }
    .menu-add-btn {
        background: linear-gradient(135deg, #111111 0%, #4a4a4a 100%);
        color: #fff;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .admin-menus-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        border: 1px solid #dddddd;
    }

    .admin-menus-table {
        width: 100%;
        border-collapse: collapse;
    }

    .admin-menus-table thead tr { border-bottom: 2px solid #e6e6e6; }
    .admin-menus-table th {
        padding: 12px;
        text-align: left;
        color: #666;
        font-weight: 600;
        font-size: 13px;
    }

    .admin-menus-table tbody tr { border-bottom: 1px solid #ececec; }
    .admin-menus-table td {
        padding: 12px;
        color: #333;
        font-size: 14px;
    }

    .menu-status {
        display: inline-block;
        background: #f0f0f0;
        color: #222222;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .menu-action-cell { text-align: center; }
    .menu-edit-link {
        color: #111111;
        text-decoration: none;
        font-weight: 600;
        margin-right: 10px;
    }

    .menu-delete-form { display: inline; }
    .menu-delete-btn {
        color: #2a2a2a;
        background: none;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .admin-menus-pagination {
        margin-top: 20px;
        text-align: center;
    }

    .admin-menus-empty {
        background: #fff;
        border-radius: 14px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        border: 1px solid #dddddd;
        color: #666;
    }

    .admin-menus-empty a {
        color: #111111;
        text-decoration: none;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="admin-menus-shell">
    <div class="admin-menus-head">
        <div>
            <h1>Kelola Menu</h1>
            <p>Tambah, edit, dan hapus menu kantin Anda.</p>
        </div>
        <a href="{{ route('admin.menus.create') }}" class="menu-add-btn">
            + Tambah Menu
        </a>
    </div>

    @if($menus->count() > 0)
    <div class="admin-menus-card">
        <table class="admin-menus-table">
            <thead>
                <tr>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="menu-action-cell">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menus as $menu)
                <tr>
                    <td>{{ $menu->name }}</td>
                    <td>{{ $menu->category?->name ?? '-' }}</td>
                    <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td>{{ $menu->stock_available }}</td>
                    <td>
                        <span class="menu-status">
                            {{ ucfirst($menu->status) }}
                        </span>
                    </td>
                    <td class="menu-action-cell">
                        <a href="{{ route('admin.menus.edit', $menu) }}" class="menu-edit-link">Edit</a>
                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="menu-delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus menu ini?')" class="menu-delete-btn">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($menus->hasPages())
    <div class="admin-menus-pagination">
        {{ $menus->links() }}
    </div>
    @endif
    @else
    <div class="admin-menus-empty">
        <p>Belum ada menu. <a href="{{ route('admin.menus.create') }}">Tambah menu sekarang!</a></p>
    </div>
    @endif
</div>
@endsection


