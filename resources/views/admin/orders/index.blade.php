@extends('layouts.app')

@section('title', 'Lihat Pesanan')

@section('styles')
<style>
    .admin-orders-shell { max-width: 1200px; }
    .admin-orders-head { margin-bottom: 28px; }
    .admin-orders-head h1 {
        color: #181818;
        margin-bottom: 8px;
        font-size: 32px;
        letter-spacing: -0.01em;
    }

    .admin-orders-head p { color: #666; }

    .admin-orders-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        border: 1px solid #dddddd;
    }

    .admin-orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .admin-orders-table thead tr { border-bottom: 2px solid #e6e6e6; }
    .admin-orders-table th {
        padding: 12px;
        text-align: left;
        color: #666;
        font-weight: 600;
        font-size: 13px;
    }

    .admin-orders-table tbody tr { border-bottom: 1px solid #ececec; }
    .admin-orders-table td {
        padding: 12px;
        color: #333;
        font-size: 14px;
    }

    .admin-order-code { font-weight: 700; }

    .admin-order-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .admin-order-status.completed {
        background: #f0f0f0;
        color: #222222;
    }

    .admin-order-status.pending {
        background: #ececec;
        color: #333333;
    }

    .admin-order-status.other {
        background: #e5e5e5;
        color: #2f2f2f;
    }

    .admin-order-action {
        text-align: center;
    }

    .admin-order-action a {
        color: #111111;
        text-decoration: none;
        font-weight: 600;
    }

    .admin-orders-pagination {
        margin-top: 20px;
        text-align: center;
    }

    .admin-orders-empty {
        background: #fff;
        border-radius: 14px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        border: 1px solid #dddddd;
        color: #666;
    }
</style>
@endsection

@section('content')
<div class="admin-orders-shell">
    <div class="admin-orders-head">
        <h1>Lihat Pesanan</h1>
        <p>Kelola dan lacak semua pesanan siswa di kantin Anda.</p>
    </div>

    @if($orders->count() > 0)
    <div class="admin-orders-card">
        <table class="admin-orders-table">
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Siswa</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="admin-order-action">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td class="admin-order-code">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                        <span class="admin-order-status @if($order->status === 'completed') completed @elseif($order->status === 'pending') pending @else other @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="admin-order-action">
                        <a href="{{ route('admin.orders.show', $order) }}">Lihat</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
    <div class="admin-orders-pagination">
        {{ $orders->links() }}
    </div>
    @endif
    @else
    <div class="admin-orders-empty">
        <p>Belum ada pesanan.</p>
    </div>
    @endif
</div>
@endsection


