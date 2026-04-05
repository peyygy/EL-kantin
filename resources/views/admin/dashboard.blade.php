@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('styles')
<style>
    .admin-dash-header {
        margin-bottom: 0;
    }

    .admin-dash-latest-title {
        margin-bottom: 12px;
    }
</style>
@endsection

@section('content')
<div class="stack">
    <div class="card">
        <div class="page-header admin-dash-header">
            <div>
                <h1>Dashboard Admin Kantin</h1>
                <p>Kelola menu, pesanan, dan laporan kantin secara terpusat.</p>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <p class="stat-label">Pesanan Hari Ini</p>
            <p class="stat-value">{{ $todayOrders }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Pesanan Pending</p>
            <p class="stat-value">{{ $pendingOrders }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total Pendapatan</p>
            <p class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total Menu</p>
            <p class="stat-value">{{ $totalMenus }}</p>
        </div>
    </div>

    <div class="actions-grid">
        <a href="{{ route('admin.menus.index') }}" class="action-card">
            <h3>Kelola Menu</h3>
            <p>Tambah, ubah, dan nonaktifkan menu kantin.</p>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="action-card">
            <h3>Kelola Pesanan</h3>
            <p>Update status pesanan siswa dari pending sampai selesai.</p>
        </a>
        <a href="{{ route('admin.reports') }}" class="action-card">
            <h3>Laporan Penjualan</h3>
            <p>Pantau performa pendapatan harian dan bulanan.</p>
        </a>
    </div>

    <div class="card">
        <h3 class="admin-dash-latest-title">Pesanan Terbaru</h3>
        @if($recentOrders->count() > 0)
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Siswa</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $order->status === 'completed' ? 'badge-success' : ($order->status === 'pending' ? 'badge-warning' : 'badge-info') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Belum ada pesanan.</p>
        @endif
    </div>
</div>
@endsection


