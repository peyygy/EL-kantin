@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('styles')
<style>
    .order-detail-shell {
        max-width: 940px;
    }

    .order-summary-grid {
        margin-bottom: 16px;
    }

    .order-status-form {
        margin-bottom: 20px;
    }

    .order-items-title {
        margin-bottom: 10px;
    }

    .order-notes-card {
        margin-top: 14px;
        background: #f5f5f5;
    }

    .order-back-btn {
        width: fit-content;
    }
</style>
@endsection

@section('content')
<div class="stack order-detail-shell">
    <div class="page-header">
        <div>
            <h1>Detail Pesanan #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
            <p>Kelola status pesanan dan cek item pembelian siswa.</p>
        </div>
    </div>

    <div class="card">
        <div class="stats-grid order-summary-grid">
            <div class="stat-card">
                <p class="stat-label">Siswa</p>
                <p>{{ $order->user->name }}</p>
                <small class="text-muted">{{ $order->user->email }}</small>
            </div>
            <div class="stat-card">
                <p class="stat-label">Status Saat Ini</p>
                <span class="badge {{ $order->status === 'completed' ? 'badge-success' : ($order->status === 'pending' ? 'badge-warning' : 'badge-info') }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="stat-card">
                <p class="stat-label">Total</p>
                <p>Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
            </div>
        </div>

        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="stack order-status-form">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Update Status</label>
                <select name="status">
                    @foreach(['pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Status</button>
        </form>

        <h3 class="order-items-title">Item Pesanan</h3>
        @if($order->items->count() > 0)
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->menu_name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->menu_price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Belum ada item pesanan.</p>
        @endif

        @if($order->notes)
            <div class="card order-notes-card">
                <p class="stat-label">Catatan Siswa</p>
                <p>{{ $order->notes }}</p>
            </div>
        @endif
    </div>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-muted order-back-btn">Kembali ke daftar</a>
</div>
@endsection


