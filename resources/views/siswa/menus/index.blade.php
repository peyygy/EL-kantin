@extends('layouts.app')

@section('title', 'Pesan Menu')

@section('styles')
<style>
    .menus-shell { max-width: 1200px; }
    .menus-head { margin-bottom: 28px; }
    .menus-head h1 {
        color: #181818;
        margin-bottom: 8px;
        font-size: 32px;
        letter-spacing: -0.01em;
    }
    .menus-head p { color: #575757; }

    .menus-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .menu-card {
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        border: 1px solid #dddddd;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .menu-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 26px rgba(0, 0, 0, 0.11);
    }

    .menu-media {
        height: 180px;
        background: linear-gradient(135deg, #111111 0%, #4a4a4a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 40px;
    }

    .menu-body { padding: 20px; }
    .menu-title { color: #1f1f1f; margin-bottom: 8px; }
    .menu-desc {
        color: #666;
        font-size: 13px;
        margin-bottom: 12px;
        line-height: 1.45;
    }

    .menu-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        gap: 8px;
    }

    .menu-price {
        color: #111111;
        font-weight: 700;
        font-size: 18px;
    }

    .menu-stock {
        background: #f0f0f0;
        color: #222222;
        padding: 4px 10px;
        border-radius: 7px;
        font-size: 12px;
    }

    .menu-order-btn {
        width: 100%;
        background: linear-gradient(135deg, #111111 0%, #4a4a4a 100%);
        color: #fff;
        border: none;
        padding: 11px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
    }

    .empty-state {
        background: #fff;
        border-radius: 14px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.08);
        border: 1px solid #dddddd;
        color: #666;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal-panel {
        background: #fff;
        border-radius: 14px;
        padding: 30px;
        max-width: 420px;
        width: 90%;
        border: 1px solid #d5d5d5;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.16);
    }

    .modal-title { color: #222; margin-bottom: 20px; }
    .modal-group { margin-bottom: 20px; }
    .modal-label {
        display: block;
        color: #333;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .modal-input,
    .modal-textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #d0d0d0;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
    }

    .modal-textarea {
        resize: vertical;
        min-height: 80px;
    }

    .modal-note {
        margin-bottom: 20px;
        padding: 12px;
        border-radius: 10px;
        background: #f4f4f4;
        border: 1px solid #dfdfdf;
        color: #444;
        font-size: 13px;
        line-height: 1.55;
    }

    .modal-actions {
        display: flex;
        gap: 10px;
    }

    .modal-actions button {
        flex: 1;
        border: none;
        padding: 12px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-confirm {
        background: linear-gradient(135deg, #111111 0%, #4a4a4a 100%);
        color: #fff;
    }

    .btn-cancel {
        background: #efefef;
        color: #333;
    }

    .modal-fallback {
        text-align: center;
        color: #666;
    }

    .btn-close {
        margin-top: 15px;
        background: #111111;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .order-form-hidden {
        display: none;
    }
</style>
@endsection

@section('content')
<div class="menus-shell">
    <div class="menus-head">
        <h1>Pesan Menu</h1>
        <p>Pilih menu favorit Anda dan lakukan pemesanan.</p>
    </div>

    @if($menus->count() > 0)
    <div class="menus-grid">
        @foreach($menus as $menu)
        <div class="menu-card">
            <div class="menu-media">
                K
            </div>
            <div class="menu-body">
                <h3 class="menu-title">{{ $menu->name }}</h3>
                <p class="menu-desc">{{ $menu->description ?? 'Menu pilihan kantin' }}</p>
                
                <div class="menu-meta">
                    <p class="menu-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                    <span class="menu-stock">
                        Stok: {{ $menu->stock ?? 'Tersedia' }}
                    </span>
                </div>

                <button type="button" onclick="orderMenu({{ $menu->id }}, '{{ $menu->name }}', {{ $menu->price }})" class="menu-order-btn">
                    + Pesan
                </button>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <p>Belum ada menu tersedia saat ini. Coba lagi nanti.</p>
    </div>
    @endif
</div>

<!-- Order Modal -->
<div id="orderModal" class="modal-overlay">
    <div class="modal-panel">
        <h3 id="modalTitle" class="modal-title">Pesan Menu</h3>
        
        <form id="orderForm" action="{{ route('siswa.orders.store') }}" method="POST" class="order-form-hidden">
            @csrf
            <input type="hidden" id="menuId" name="menu_id">
            <input type="hidden" name="payment_method" value="qris">
            
            <div class="modal-group">
                <label class="modal-label">Jumlah</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1" class="modal-input">
            </div>

            <div class="modal-group">
                <label class="modal-label">Catatan Pesanan</label>
                <textarea name="notes" class="modal-textarea" placeholder="Contoh: tanpa kacang, pedas, dll..."></textarea>
            </div>

            <div class="modal-note">
                <p>
                    Pembayaran siswa menggunakan <strong>E-Wallet (QRIS)</strong>. Setelah pesanan dibuat, selesaikan pembayaran dari aplikasi e-wallet pihak ketiga Anda.
                </p>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-confirm">
                    Pesan Sekarang
                </button>
                <button type="button" onclick="closeOrderModal()" class="btn-cancel">
                    Batal
                </button>
            </div>
        </form>

        <div id="noOrderForm" class="modal-fallback">
            <p>Menu tidak bisa dipesan.</p>
            <button type="button" onclick="closeOrderModal()" class="btn-close">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
function orderMenu(menuId, menuName, price) {
    document.getElementById('modalTitle').textContent = 'Pesan ' + menuName;
    document.getElementById('menuId').value = menuId;
    document.getElementById('quantity').value = 1;
    document.getElementById('orderForm').style.display = 'block';
    document.getElementById('noOrderForm').style.display = 'none';
    document.getElementById('orderModal').style.display = 'flex';
}

function closeOrderModal() {
    document.getElementById('orderModal').style.display = 'none';
}

document.getElementById('orderModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeOrderModal();
    }
});
</script>
@endsection


