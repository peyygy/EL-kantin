@extends('layouts.app')

@section('title', 'Kelola Kantin')

@section('styles')
<style>
    .sa-index-actions {
        justify-content: flex-start;
        gap: 8px;
    }

    .sa-inline-form {
        display: inline;
    }

    .sa-pagination {
        margin-top: 14px;
    }
</style>
@endsection

@section('content')
<div class="stack">
    <div class="page-header">
        <div>
            <h1>Kelola Kantin</h1>
            <p>Atur data kantin, status operasional, dan kontak.</p>
        </div>
        <a href="{{ route('superadmin.canteens.create') }}" class="btn btn-primary">Tambah Kantin</a>
    </div>

    <div class="card">
        @if($canteens->count() > 0)
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Kantin</th>
                            <th>Lokasi</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($canteens as $canteen)
                            <tr>
                                <td>{{ $canteen->name }}</td>
                                <td>{{ $canteen->address }}</td>
                                <td>{{ $canteen->phone ?: '-' }}</td>
                                <td>
                                    <span class="badge {{ $canteen->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                        {{ ucfirst($canteen->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex-between sa-index-actions">
                                        <a href="{{ route('superadmin.canteens.show', $canteen) }}" class="btn btn-muted">Detail</a>
                                        <a href="{{ route('superadmin.canteens.edit', $canteen) }}" class="btn btn-primary">Edit</a>
                                        <form action="{{ route('superadmin.canteens.destroy', $canteen) }}" method="POST" class="sa-inline-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus kantin ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($canteens->hasPages())
                <div class="sa-pagination">{{ $canteens->links() }}</div>
            @endif
        @else
            <p class="text-muted">Belum ada kantin. Silakan tambahkan data kantin baru.</p>
        @endif
    </div>
</div>
@endsection


