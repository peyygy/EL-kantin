@extends('layouts.app')

@section('title', 'Dashboard Super Admin')

@section('styles')
<style>
    .super-dash-header {
        margin-bottom: 0;
    }

    .super-dash-latest-title {
        margin-bottom: 12px;
    }
</style>
@endsection

@section('content')
<div class="stack">
    <div class="card">
        <div class="page-header super-dash-header">
            <div>
                <h1>Dashboard Super Admin</h1>
                <p>Monitor metrik global dan kontrol seluruh operasional sistem kantin.</p>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <p class="stat-label">Total Pengguna</p>
            <p class="stat-value">{{ $totalUsers }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total Kantin</p>
            <p class="stat-value">{{ $totalCanteens }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total Pesanan</p>
            <p class="stat-value">{{ $totalOrders }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total Pendapatan</p>
            <p class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="actions-grid">
        <a href="{{ route('superadmin.users.index') }}" class="action-card">
            <h3>Kelola Pengguna</h3>
            <p>Tambah, edit, dan atur status user.</p>
        </a>
        <a href="{{ route('superadmin.canteens.index') }}" class="action-card">
            <h3>Kelola Kantin</h3>
            <p>Atur profil kantin aktif/nonaktif.</p>
        </a>
        <a href="{{ route('superadmin.reports') }}" class="action-card">
            <h3>Laporan Sistem</h3>
            <p>Lihat tren transaksi dan performa harian.</p>
        </a>
        <a href="{{ route('superadmin.settings') }}" class="action-card">
            <h3>Pengaturan Sistem</h3>
            <p>Sesuaikan konfigurasi global aplikasi.</p>
        </a>
    </div>

    <div class="card">
        <h3 class="super-dash-latest-title">Pesanan Terbaru (Semua Kantin)</h3>
        @if($recentOrders->count() > 0)
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Siswa</th>
                            <th>Kantin</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td>{{ $order->canteen->name ?? '-' }}</td>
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
            <p class="text-muted">Belum ada pesanan pada sistem.</p>
        @endif
    </div>
</div>
@endsection


