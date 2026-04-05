@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('styles')
<style>
    .siswa-dash-header {
        margin-bottom: 0;
    }

    .siswa-dash-latest-row {
        margin-bottom: 12px;
    }
</style>
@endsection

@section('content')
<div class="stack">
    <div class="card">
        <div class="page-header siswa-dash-header">
            <div>
                <h1>Selamat datang, {{ auth()->user()->name }}</h1>
                <p>Pesan makanan lebih cepat, pantau status, dan lakukan pembayaran lewat e-wallet pihak ketiga.</p>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <p class="stat-label">Metode Pembayaran</p>
            <p class="stat-value">E-Wallet</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Pesanan Aktif</p>
            <p class="stat-value">{{ $recentOrders->where('status', 'pending')->count() }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Pesanan Selesai</p>
            <p class="stat-value">{{ $recentOrders->where('status', 'completed')->count() }}</p>
        </div>
    </div>

    <div class="actions-grid">
        <a href="{{ route('siswa.menus') }}" class="action-card">
            <h3>Pesan Menu</h3>
            <p>Cek menu terbaru dari seluruh kantin aktif.</p>
        </a>
        <a href="{{ route('siswa.orders') }}" class="action-card">
            <h3>Riwayat Pesanan</h3>
            <p>Lihat pesanan aktif, selesai, dan dibatalkan.</p>
        </a>
        <a href="{{ route('siswa.balance') }}" class="action-card">
            <h3>Aktivasi E-Wallet</h3>
            <p>Hubungkan akun e-wallet pihak ketiga untuk pembayaran.</p>
        </a>
    </div>

    <div class="card">
        <div class="flex-between siswa-dash-latest-row">
            <h3>Pesanan Terbaru</h3>
        </div>

        @if($recentOrders->count() > 0)
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders->take(5) as $order)
                            <tr>
                                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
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
            <p class="text-muted">Belum ada pesanan. Mulai dari halaman menu.</p>
        @endif
    </div>
</div>
@endsection


