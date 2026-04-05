@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('styles')
<style>
    .orders-shell { max-width: 1000px; }
    .orders-head { margin-bottom: 28px; }
    .orders-head h1 {
        color: #181818;
        margin-bottom: 8px;
        font-size: 32px;
        letter-spacing: -0.01em;
    }

    .orders-head p { color: #5f5f5f; }

    .orders-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        border: 1px solid #dddddd;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .orders-table thead tr { border-bottom: 2px solid #e4e4e4; }
    .orders-table th {
        padding: 15px;
        text-align: left;
        color: #666;
        font-weight: 600;
        font-size: 13px;
    }

    .order-row {
        border-bottom: 1px solid #e7e7e7;
        cursor: pointer;
    }

    .orders-table td {
        padding: 15px;
        color: #333;
        vertical-align: top;
        font-size: 14px;
    }

    .order-code { font-weight: 700; }
    .pay-method {
        display: inline-block;
        margin-bottom: 4px;
        font-size: 12px;
        color: #525252;
    }

    .pay-status {
        display: inline-block;
        font-size: 11px;
        color: #666666;
    }

    .pay-none {
        font-size: 12px;
        color: #8a8a8a;
    }

    .order-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .order-badge.completed {
        background: #f0f0f0;
        color: #222222;
    }

    .order-badge.pending {
        background: #ececec;
        color: #333333;
    }

    .order-badge.other {
        background: #e5e5e5;
        color: #2f2f2f;
    }

    .order-detail-row {
        display: none;
        background: #f5f5f5;
    }

    .order-detail-row td { padding: 20px; }
    .order-detail-row h4 {
        color: #333;
        margin-bottom: 10px;
    }

    .order-detail-list {
        margin: 10px 0;
        padding-left: 20px;
        color: #666;
    }

    .order-detail-list li { margin-bottom: 5px; }
    .order-note { color: #666; font-size: 13px; }

    .payment-info {
        margin-top: 10px;
        font-size: 13px;
        color: #525252;
    }

    .payment-info p { margin: 0 0 6px; }
    .payment-warning { color: #333333; }

    .cancel-form {
        margin-top: 15px;
        display: inline;
    }

    .cancel-btn {
        background: #ebebeb;
        color: #2a2a2a;
        border: none;
        padding: 8px 16px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }

    .orders-pagination {
        margin-top: 20px;
        text-align: center;
    }

    .orders-empty {
        background: #fff;
        border-radius: 14px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        border: 1px solid #dddddd;
        color: #666;
    }

    .orders-empty a {
        color: #111111;
        text-decoration: none;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="orders-shell">
    <div class="orders-head">
        <h1>Pesanan Saya</h1>
        <p>Kelola dan lacak semua pesanan Anda.</p>
    </div>

    @if($orders->count() > 0)
    <div class="orders-card">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr class="order-row" onclick="toggleDetails({{ $order->id }})">
                    <td class="order-code">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                        @if($order->payment)
                            <span class="pay-method">{{ strtoupper($order->payment->payment_method) }}</span><br>
                            <span class="pay-status">{{ strtoupper($order->payment->status) }}</span>
                        @else
                            <span class="pay-none">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="order-badge @if($order->status === 'completed') completed @elseif($order->status === 'pending') pending @else other @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                </tr>
                <tr id="details-{{ $order->id }}" class="order-detail-row">
                    <td colspan="5">
                        <h4>Detail Pesanan:</h4>
                        @if($order->orderItems->count() > 0)
                        <ul class="order-detail-list">
                            @foreach($order->orderItems as $item)
                            <li>{{ $item->menu_name ?? ($item->menu->name ?? 'Menu tidak tersedia') }} x{{ $item->quantity }} = Rp {{ number_format($item->subtotal, 0, ',', '.') }}</li>
                            @endforeach
                        </ul>
                        @endif
                        @if($order->notes)
                        <p class="order-note"><strong>Catatan:</strong> {{ $order->notes }}</p>
                        @endif
                        @if($order->payment)
                        <div class="payment-info">
                            <p><strong>Metode:</strong> E-Wallet (QRIS)</p>
                            <p><strong>Status Pembayaran:</strong> {{ strtoupper($order->payment->status) }}</p>
                            @if($order->payment->reference_code)
                            <p><strong>Kode Referensi:</strong> {{ $order->payment->reference_code }}</p>
                            @endif
                            <div class="qris-image-wrap" style="margin: 10px 0;">
                                <p><strong>QRIS Pembayaran:</strong></p>
                                <img src="{{ $order->payment->payment_details['qr_image'] ?? url('/qris/gye-store-qris.png') }}" alt="QRIS Gye Store" style="max-width: 260px; width: 100%; border: 1px solid #ddd; border-radius: 8px;">
                            </div>
                            @if($order->payment->status === 'pending')
                            <p class="payment-warning">Selesaikan pembayaran melalui aplikasi e-wallet pihak ketiga agar pesanan diproses lebih lanjut.</p>
                            @endif
                        </div>
                        @endif
                        @if($order->status === 'pending')
                        <form action="{{ route('siswa.orders.cancel', $order->id) }}" method="POST" class="cancel-form">
                            @csrf
                            @method('PUT')
                            <button type="submit" onclick="return confirm('Yakin ingin membatalkan pesanan ini?')" class="cancel-btn">
                                Batalkan Pesanan
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="orders-pagination">
        {{ $orders->links() }}
    </div>
    @endif
    @else
    <div class="orders-empty">
        <p>Belum ada pesanan. <a href="{{ route('siswa.menus') }}">Pesan menu sekarang!</a></p>
    </div>
    @endif
</div>

<script>
function toggleDetails(orderId) {
    const details = document.getElementById('details-' + orderId);
    if (details.style.display === 'none') {
        details.style.display = 'table-row';
    } else {
        details.style.display = 'none';
    }
}
</script>
@endsection


